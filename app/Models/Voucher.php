<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_PERCENT = 'percent';

    public const TYPE_FIXED = 'fixed';

    public const TYPES = [
        self::TYPE_PERCENT => 'Persentase (%)',
        self::TYPE_FIXED => 'Nominal Tetap (Rp)',
    ];

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'max_discount',
        'min_purchase',
        'usage_limit',
        'used_count',
        'per_customer_limit',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'max_discount' => 'integer',
            'min_purchase' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'per_customer_limit' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(int $eligibleSubtotal): int
    {
        if ($eligibleSubtotal <= 0 || $this->value <= 0) {
            return 0;
        }

        if ($this->type === self::TYPE_PERCENT) {
            $discount = (int) floor(($eligibleSubtotal * min(100, $this->value)) / 100);

            if ($this->max_discount !== null && $this->max_discount > 0) {
                $discount = min($discount, $this->max_discount);
            }

            return min($discount, $eligibleSubtotal);
        }

        return min($this->value, $eligibleSubtotal);
    }

    public function formattedValue(): string
    {
        if ($this->type === self::TYPE_PERCENT) {
            $text = $this->value.'%';

            if ($this->max_discount) {
                $text .= ' (maks. '.rupiah($this->max_discount).')';
            }

            return $text;
        }

        return rupiah($this->value);
    }
}
