<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    use HasFactory;

    public const TYPE_FIXED = 'fixed';
    public const TYPE_PERCENT = 'percent';

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'amount',
        'is_active',
        'starts_at',
        'expires_at',
        'max_uses',
        'used_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = Carbon::now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && $now->greaterThan($this->expires_at)) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function validationMessage(): ?string
    {
        if (! $this->is_active) {
            return 'This discount code is no longer active.';
        }

        $now = Carbon::now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return 'This discount code is not active yet.';
        }

        if ($this->expires_at && $now->greaterThan($this->expires_at)) {
            return 'This discount code has expired.';
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return 'This discount code has reached its usage limit.';
        }

        return null;
    }

    public function calculateDiscount(float $amount): float
    {
        if (! $this->isCurrentlyActive()) {
            return 0.0;
        }

        if ($this->discount_type === self::TYPE_PERCENT) {
            return round($amount * ($this->amount / 100), 2);
        }

        return min(round($this->amount, 2), $amount);
    }
}
