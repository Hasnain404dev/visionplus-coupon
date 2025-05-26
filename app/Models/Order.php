<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'session_id',
        'total_amount',
        'payment_method',
        'status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company_name',
        'country',
        'address',
        'address2',
        'city',
        'state',
        'zipcode',
        'order_notes',
        'admin_notes',
        'different_shipping',
        'shipping_country',
        'shipping_address',
        'shipping_address2',
        'shipping_city',
        'shipping_state',
        'shipping_zipcode'
    ];
    // app/Models/Order.php
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
