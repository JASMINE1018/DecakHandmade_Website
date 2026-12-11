<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCustomizationOption;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class PricingService
{
    /**
     * Hitung kutipan harga dari payload pesanan. Harga tidak pernah diterima dari klien.
     *
     * @param  array<int, array{product_id:int, variant_id?:int|null, quantity:int, customizations?:array, note?:string|null}>  $items
     * @return array{
     *     items: array<int, array<string, mixed>>,
     *     subtotal: int,
     *     product_discount_total: int,
     *     voucher: ?Voucher,
     *     voucher_discount: int,
     *     discount_total: int,
     *     net_subtotal: int,
     *     eligible_subtotal: int
     * }
     */
    public function quote(array $items, ?string $voucherCode = null, ?Customer $customer = null): array
    {
        $lines = [];
        $subtotal = 0;
        $productDiscountTotal = 0;
        $eligibleSubtotal = 0;

        foreach ($items as $index => $row) {
            $product = Product::query()->active()->find($row['product_id'] ?? null);

            if (! $product) {
                throw ValidationException::withMessages([
                    "items.$index.product_id" => 'Produk tidak ditemukan atau tidak aktif.',
                ]);
            }

            $variant = null;
            if (! empty($row['variant_id'])) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->where('is_active', true)
                    ->find($row['variant_id']);

                if (! $variant) {
                    throw ValidationException::withMessages([
                        "items.$index.variant_id" => 'Variasi tidak sesuai dengan produk.',
                    ]);
                }
            }

            $customizations = $this->resolveCustomizations($product, $row['customizations'] ?? [], $index);
            $quantity = max(1, (int) ($row['quantity'] ?? 1));

            $originalBasePrice = (int) $product->base_price;
            $productDiscountPerUnit = $product->hasActiveDiscount() ? $product->baseDiscountAmount() : 0;
            $discountedBasePrice = max(0, $originalBasePrice - $productDiscountPerUnit);
            $extras = (int) ($variant?->price_adjustment ?? 0) + $customizations->sum(fn (array $c) => $c['price']);

            $originalUnitPrice = $originalBasePrice + $extras;
            $unitPrice = $discountedBasePrice + $extras;
            $lineTotal = $unitPrice * $quantity;
            $lineDiscount = $productDiscountPerUnit * $quantity;

            $subtotal += $lineTotal;
            $productDiscountTotal += $lineDiscount;

            if ($productDiscountPerUnit === 0) {
                $eligibleSubtotal += $lineTotal;
            }

            $lines[] = [
                'product' => $product,
                'variant' => $variant,
                'customizations' => $customizations,
                'quantity' => $quantity,
                'original_unit_price' => $originalUnitPrice,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'discount_amount' => $lineDiscount,
                'note' => $row['note'] ?? null,
            ];
        }

        $voucher = null;
        $voucherDiscount = 0;
        $normalizedCode = strtoupper(trim((string) $voucherCode));

        if ($normalizedCode !== '') {
            $voucher = $this->resolveVoucher($normalizedCode, $eligibleSubtotal, $customer);
            $voucherDiscount = $voucher->calculateDiscount($eligibleSubtotal);
        }

        return [
            'items' => $lines,
            'subtotal' => $subtotal,
            'product_discount_total' => $productDiscountTotal,
            'voucher' => $voucher,
            'voucher_discount' => $voucherDiscount,
            'discount_total' => $productDiscountTotal + $voucherDiscount,
            'net_subtotal' => max(0, $subtotal - $voucherDiscount),
            'eligible_subtotal' => $eligibleSubtotal,
        ];
    }

    public function resolveVoucher(string $code, int $eligibleSubtotal, ?Customer $customer = null): Voucher
    {
        $normalizedCode = strtoupper(trim($code));
        $voucher = Voucher::query()->where('code', $normalizedCode)->first();

        if (! $voucher || ! $voucher->is_active) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Kode voucher tidak ditemukan atau tidak aktif.',
            ]);
        }

        $now = now();

        if ($voucher->starts_at && $now->lt($voucher->starts_at)) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Kode voucher belum mulai berlaku.',
            ]);
        }

        if ($voucher->ends_at && $now->gt($voucher->ends_at)) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Kode voucher sudah kedaluwarsa.',
            ]);
        }

        if ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Kuota pemakaian voucher sudah habis.',
            ]);
        }

        if ($customer && $voucher->per_customer_limit !== null) {
            $customerUses = Order::withTrashed()
                ->where('customer_id', $customer->id)
                ->where('voucher_id', $voucher->id)
                ->where('status', '<>', Order::STATUS_CANCELLED)
                ->count();

            if ($customerUses >= $voucher->per_customer_limit) {
                throw ValidationException::withMessages([
                    'voucher_code' => 'Pelanggan sudah mencapai batas pemakaian voucher ini.',
                ]);
            }
        }

        if ($eligibleSubtotal <= 0) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher tidak dapat digabungkan dengan produk yang sedang diskon.',
            ]);
        }

        if ($eligibleSubtotal < $voucher->min_purchase) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Minimal belanja produk harga normal untuk voucher ini adalah '.rupiah($voucher->min_purchase).'.',
            ]);
        }

        return $voucher;
    }

    private function resolveCustomizations(Product $product, array $rows, int $index): Collection
    {
        $resolved = collect();
        $textOptions = 0;
        $seenOptions = [];

        foreach ($rows as $row) {
            if (empty($row['option_id'])) {
                continue;
            }

            if (isset($seenOptions[(int) $row['option_id']])) {
                throw ValidationException::withMessages([
                    "items.$index.customizations" => 'Opsi personalisasi tidak boleh dipilih lebih dari sekali.',
                ]);
            }

            $seenOptions[(int) $row['option_id']] = true;

            /** @var ProductCustomizationOption|null $option */
            $option = ProductCustomizationOption::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($row['option_id']);

            if (! $option) {
                throw ValidationException::withMessages([
                    "items.$index.customizations" => 'Opsi personalisasi tidak sesuai dengan produk.',
                ]);
            }

            $value = trim((string) ($row['value'] ?? ''));

            if ($value === '' && $option->is_required) {
                throw ValidationException::withMessages([
                    "items.$index.customizations" => "Opsi {$option->name} wajib diisi.",
                ]);
            }

            if ($value === '') {
                continue;
            }

            if ($option->max_length && mb_strlen($value) > $option->max_length) {
                throw ValidationException::withMessages([
                    "items.$index.customizations" => "Teks {$option->name} maksimal {$option->max_length} karakter.",
                ]);
            }

            if ($option->input_type === 'text') {
                $textOptions++;
                if ($textOptions > 1) {
                    throw ValidationException::withMessages([
                        "items.$index.customizations" => 'Satu item hanya boleh memakai satu opsi teks personalisasi.',
                    ]);
                }
            }

            $resolved->push([
                'option' => $option,
                'option_name' => $option->name,
                'input_type' => $option->input_type,
                'value' => $value,
                'price' => (int) $option->price,
            ]);
        }

        return $resolved;
    }
}
