<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly AuditLogService $audit,
    ) {}

    public function create(array $data, Admin $admin): Product
    {
        $discount = $this->extractDiscount($data);

        $product = Product::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'sku' => $data['sku'],
            'description' => $data['description'] ?? null,
            'base_price' => (int) $data['base_price'],
            ...$discount,
            'stock' => 0,
            'min_stock' => isset($data['min_stock']) && $data['min_stock'] !== '' ? (int) $data['min_stock'] : (int) Setting::get('low_stock_threshold', 3),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        $stock = max(0, (int) ($data['stock'] ?? 0));
        $this->inventory->initial($product, $stock, $admin, 'Stok awal produk');

        $this->audit->record('product.created', $product, null, $product->only(['name', 'sku', 'base_price', 'stock']), $admin);

        return $product->fresh();
    }

    public function update(Product $product, array $data, Admin $admin): Product
    {
        $token = $data['updated_at_token'] ?? null;

        if ($token && $token !== $product->updated_at?->toIso8601String()) {
            throw ValidationException::withMessages([
                'updated_at_token' => 'Data produk sudah berubah oleh admin lain. Muat ulang halaman sebelum menyimpan.',
            ]);
        }

        $before = $product->only(['name', 'sku', 'base_price', 'discount_type', 'discount_value', 'discount_max_amount', 'min_stock', 'is_active', 'category_id']);
        $discount = $this->extractDiscount($data);

        $product->fill([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'sku' => $data['sku'],
            'description' => $data['description'] ?? null,
            'base_price' => (int) $data['base_price'],
            ...$discount,
            'min_stock' => (int) ($data['min_stock'] ?? 0),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        if ($product->isDirty('name')) {
            $product->slug = $this->uniqueSlug($data['name'], $product->id);
        }

        $product->save();

        $this->audit->record('product.updated', $product, $before, $product->only(array_keys($before)), $admin);

        return $product;
    }

    public function archive(Product $product, Admin $admin): void
    {
        $inActiveOrder = Order::query()
            ->whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
            ->exists();

        if ($inActiveOrder) {
            throw ValidationException::withMessages([
                'product' => 'Produk masih dipakai pada pesanan Diproses atau In Delivery sehingga tidak dapat diarsipkan.',
            ]);
        }

        $before = $product->only(['name', 'sku', 'deleted_at']);
        $product->delete();

        $this->audit->record('product.archived', $product, $before, ['deleted_at' => now()], $admin);
    }

    private function extractDiscount(array $data): array
    {
        $type = $data['discount_type'] ?? null;

        if (! in_array($type, ['percent', 'fixed'], true)) {
            return [
                'discount_type' => null,
                'discount_value' => null,
                'discount_max_amount' => null,
                'discount_starts_at' => null,
                'discount_ends_at' => null,
            ];
        }

        return [
            'discount_type' => $type,
            'discount_value' => isset($data['discount_value']) ? (int) $data['discount_value'] : null,
            'discount_max_amount' => $type === 'percent' && ! empty($data['discount_max_amount']) ? (int) $data['discount_max_amount'] : null,
            'discount_starts_at' => ! empty($data['discount_starts_at'])
                ? Carbon::parse($data['discount_starts_at'], 'Asia/Jakarta')->utc()
                : null,
            'discount_ends_at' => ! empty($data['discount_ends_at'])
                ? Carbon::parse($data['discount_ends_at'], 'Asia/Jakarta')->utc()
                : null,
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 2;

        while (Product::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
