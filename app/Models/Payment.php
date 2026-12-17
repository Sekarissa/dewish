<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_reference',
        'payment_method',
        'provider',
        'amount',
        'status',
        'proof_image',
        'transaction_id',
        'gateway_response',
        'expires_at',
        'verified_by',
        'verified_at',
        'paid_at',
        'failure_reason',
        'seller_order_id',
        'payment_details_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'paid_at' => 'datetime',
            'payment_details_snapshot' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }

    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    public function proofs()
    {
        return $this->hasMany(PaymentProof::class);
    }
}
