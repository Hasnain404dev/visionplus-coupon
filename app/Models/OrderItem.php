<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'color_name',
        'price',
        'total',

    ];



    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function prescription()
    {
        return $this->belongsTo(Prescription::class, 'product_id', 'product_id');
    }

    public function lensesPrescription()
    {
        return $this->belongsTo(LensesPrescription::class, 'product_id', 'product_id');
    }
}
