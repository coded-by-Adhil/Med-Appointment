<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Payment of one booking.
 */
class Payment extends Model
{
    public const PAID = 1;

    public const REFUNDED = 2;

    protected $fillable = [
        'method', 'card_holder', 'card_brand', 'card_last4', 'transaction_id', 'amount', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'status' => 'integer', 'paid_at' => 'datetime'];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function statusLabel(): string
    {
        return $this->status === self::REFUNDED ? 'Refunded' : 'Paid';
    }
}
