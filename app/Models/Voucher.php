<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'created_by',
        'creator_role',
        'store_id',
        'code',
        'name',
        'type',
        'discount_type',
        'discount_value',
        'minimum_purchase',
        'maximum_discount',
        'quota',
        'usage_count',
        'per_user_limit',
        'starts_at',
        'ends_at',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'minimum_purchase' => 'decimal:2',
            'maximum_discount' => 'decimal:2',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    public function isAvailable(): bool
    {
        $now = now();

        return $this->is_active
            && (!$this->starts_at || $now->greaterThanOrEqualTo($this->starts_at))
            && (!$this->ends_at || $now->lessThanOrEqualTo($this->ends_at))
            && ($this->quota === null || $this->usage_count < $this->quota);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(VoucherClaim::class);
    }
}
