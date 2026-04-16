<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Customer model
 *
 * Represents a customer account in the system
 */
class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'email',
        'name',
        'phone',
        'address'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get customer's orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get customer's active subscription
     */
    public function subscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active');
    }
}
