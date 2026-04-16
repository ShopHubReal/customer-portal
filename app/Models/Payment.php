<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Payment model
 *
 * Represents a payment transaction
 */
class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'transaction_id',
        'customer_id',
        'amount',
        'currency',
        'status',
        'payment_method',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the customer that owns the payment
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
