<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'base_price',
        'discount_type',
        'discount_value',
        'discount_max_amount',
        'discount_starts_at',
        'discount_ends_at',
        'stock',
        'min_stock',
        'is_active',
        'gallery',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'discount_value' => 'integer',
            'discount_max_amount' => 'integer',
            'discount_starts_at' => 'datetime',
            'discount_ends_at' => 'datetime',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'is_active' => 'boolean',
            'gallery' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function customizationOptions(): HasMany
    {
        return $this->hasMany(ProductCustomizationOption::class)->orderBy('sort_order');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'wishlists', 'product_id', 'customer_id')->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getImageUrl(string $size = 'card'): string
    {
        $first = is_array($this->gallery) && count($this->gallery) > 0 ? $this->gallery[0] : null;

        if (! $first) {
            return asset('images/products/tote-senja.png');
        }

        if (str_starts_with($first, 'http://') || str_starts_with($first, 'https://')) {
            return $first;
        }

        if (preg_match('/\.(webp|jpg|jpeg|png|svg)$/i', $first)) {
            return asset('storage/'.ltrim($first, '/'));
        }

        return asset("storage/{$first}-{$size}.webp");
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function hasActiveDiscount(): bool
    {
        if (! in_array($this->discount_type, [Voucher::TYPE_PERCENT, Voucher::TYPE_FIXED], true)) {
            return false;
        }

        if ((int) $this->discount_value <= 0) {
            return false;
        }

        $now = now();

        if ($this->discount_starts_at && $now->lt($this->discount_starts_at)) {
            return false;
        }

        if ($this->discount_ends_at && $now->gt($this->discount_ends_at)) {
            return false;
        }

        return $this->baseDiscountAmount() > 0;
    }

    public function baseDiscountAmount(): int
    {
        if (! in_array($this->discount_type, [Voucher::TYPE_PERCENT, Voucher::TYPE_FIXED], true) || (int) $this->discount_value <= 0) {
            return 0;
        }

        if ($this->discount_type === Voucher::TYPE_PERCENT) {
            $discount = (int) floor(($this->base_price * min(100, (int) $this->discount_value)) / 100);

            if ($this->discount_max_amount !== null && $this->discount_max_amount > 0) {
                $discount = min($discount, (int) $this->discount_max_amount);
            }

            return min($discount, $this->base_price);
        }

        return min((int) $this->discount_value, $this->base_price);
    }

    public function discountedBasePrice(): int
    {
        if (! $this->hasActiveDiscount()) {
            return (int) $this->base_price;
        }

        return max(0, (int) $this->base_price - $this->baseDiscountAmount());
    }

    public function discountBadgeLabel(): ?string
    {
        if (! $this->hasActiveDiscount()) {
            return null;
        }

        if ($this->discount_type === Voucher::TYPE_PERCENT) {
            return '-'.min(100, (int) $this->discount_value).'%';
        }

        return '-'.rupiah($this->baseDiscountAmount());
    }
}
