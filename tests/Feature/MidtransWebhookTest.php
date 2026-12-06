<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'midtrans.server_key' => 'test-midtrans-server-key',
            'midtrans.signature_server_key' => '',
        ]);
    }

    public function test_midtrans_webhook_marks_order_as_paid_automatically(): void
    {
        $customer = Customer::create([
            'name' => 'Ayu Pramesti',
            'email' => 'ayu@example.test',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
        ]);
        $order = Order::create([
            'order_number' => 'ORD-000999',
            'customer_id' => $customer->id,
            'status' => Order::STATUS_PROCESSING,
            'source' => 'storefront',
            'subtotal' => 150000,
            'shipping_cost' => 0,
            'grand_total' => 150000,
            'payment_method' => 'ewallet',
            'payment_status' => 'pending',
        ]);

        $this->assertSame('pending', $order->payment_status);
        $this->assertFalse($order->isPaid());

        $serverKey = config('midtrans.server_key');
        $signature = hash('sha512', 'ORD-000999'.'200'.'150000'.$serverKey);

        $payload = [
            'order_id' => 'ORD-000999',
            'status_code' => '200',
            'gross_amount' => '150000',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'order_id' => 'ORD-000999',
            'payment_status' => 'settlement',
        ]);

        $order->refresh();
        $this->assertSame('settlement', $order->payment_status);
        $this->assertTrue($order->isPaid());
        $this->assertSame('Lunas', $order->paymentStatusLabel());
    }

    public function test_midtrans_webhook_handles_expired_order(): void
    {
        $customer = Customer::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567891',
            'password' => bcrypt('password123'),
        ]);
        $order = Order::create([
            'order_number' => 'ORD-000998',
            'customer_id' => $customer->id,
            'status' => Order::STATUS_PROCESSING,
            'source' => 'storefront',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'grand_total' => 100000,
            'payment_method' => 'bank',
            'payment_status' => 'pending',
        ]);

        $serverKey = config('midtrans.server_key');
        $signature = hash('sha512', 'ORD-000998'.'200'.'100000'.$serverKey);

        $payload = [
            'order_id' => 'ORD-000998',
            'status_code' => '200',
            'gross_amount' => '100000',
            'signature_key' => $signature,
            'transaction_status' => 'expire',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertOk();

        $order->refresh();
        $this->assertSame('expire', $order->payment_status);
        $this->assertSame('Kedaluwarsa', $order->paymentStatusLabel());
    }
}
