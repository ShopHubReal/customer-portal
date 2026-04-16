<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Order model
 */
class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'total',
        'status',
        'items',
        'payment_transaction_id'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'items' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
