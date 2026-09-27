<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'tran_id',
        'name',
        'account_number',
        'amount',
        'currency',
        'status',
        'payway_status_code',
        'apv',
        'bank_ref',
        'payment_type',
        'raw_callback',
        'callback_received_at',
        'failure_reason',
    ];

    protected $casts = [
        'raw_callback' => 'array',
        'callback_received_at' => 'datetime',
        'amount' => 'integer',
    ];

    // Never accidentally serialize the account number into a public API
    // response / log dump without thinking about it first.
    protected $hidden = [];

    public function markSuccessful(array $paywayData): void
    {
        $this->update([
            'status' => 'success',
            'payway_status_code' => $paywayData['status'] ?? null,
            'apv' => $paywayData['apv'] ?? null,
            'bank_ref' => $paywayData['bank_ref'] ?? null,
            'payment_type' => $paywayData['payment_type'] ?? null,
            'raw_callback' => $paywayData,
            'callback_received_at' => now(),
        ]);
    }

    public function markFailed(array $paywayData, ?string $reason = null): void
    {
        $this->update([
            'status' => 'failed',
            'payway_status_code' => $paywayData['status'] ?? null,
            'raw_callback' => $paywayData,
            'callback_received_at' => now(),
            'failure_reason' => $reason,
        ]);
    }
}
