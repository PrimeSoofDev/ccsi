<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

/**
 * Donation Model
 * 
 * Represents donations:
 * - One-time donations
 * - Recurring subscriptions
 * - Payment tracking
 */
class Donation extends BaseModel
{
    use HasTimestamps;

    protected string $table = 'donations';

    protected array $fillable = [
        'tenant_id',
        'donor_id',
        'amount',
        'currency',
        'donation_type',
        'status',
        'transaction_id',
        'payment_method',
        'recurring_interval',
        'next_charge_date',
        'is_anonymous',
    ];

    protected array $casts = [
        'amount' => 'float',
        'is_anonymous' => 'bool',
    ];

    /**
     * Get donor
     */
    public function donor()
    {
        return User::find($this->donor_id);
    }

    /**
     * Check if donation is recurring
     */
    public function isRecurring(): bool
    {
        return $this->donation_type === 'recurring';
    }

    /**
     * Get donation receipt
     */
    public function getReceipt(): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'date' => $this->created_at,
            'donor' => $this->is_anonymous ? 'Anonymous' : $this->donor()->getProfile(),
        ];
    }
}
