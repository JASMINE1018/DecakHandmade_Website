<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(
        Request $request,
        MidtransService $midtransService,
        OrderService $orderService,
    ): JsonResponse {
        $payload = $request->all();

        $orderNumber = $payload['order_id'] ?? null;
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        if (! $orderNumber) {
            return response()->json(['message' => 'Missing order_id'], 400);
        }

        /** @var Order|null $order */
        $order = Order::where('order_number', $orderNumber)->first();

        if (! $order) {
            Log::warning('Midtrans webhook: Order not found', ['order_id' => $orderNumber]);

            return response()->json(['message' => 'Order not found'], 404);
        }

        // Verifikasi signature jika signature_key dikirim
        if ($signatureKey !== '' && ! $midtransService->isValidSignature($orderNumber, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans webhook: Invalid signature', [
                'order_id' => $orderNumber,
                'signature_key' => $signatureKey,
            ]);

            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        // Simpan log raw payload
        $currentRaw = is_array($order->payment_raw_response) ? $order->payment_raw_response : [];
        $order->payment_raw_response = array_merge($currentRaw, ['last_notification' => $payload]);

        if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            if ($fraudStatus === 'challenge') {
                $order->payment_status = 'challenge';
                $order->save();
            } else {
                // Tandai lunas otomatis
                $orderService->markAsPaid(
                    $order,
                    null,
                    "Pembayaran otomatis terkonfirmasi lunas via Midtrans ({$transactionStatus})",
                );
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
            $order->payment_status = $transactionStatus;
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $order->status,
                'to_status' => $order->status,
                'note' => "Status pembayaran Midtrans: {$transactionStatus}",
                'changed_by' => null,
                'created_at' => now(),
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->payment_status = 'pending';
            $order->save();
        }

        return response()->json([
            'status' => 'success',
            'order_id' => $order->order_number,
            'payment_status' => $order->fresh()->payment_status,
        ]);
    }
}
