<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'discountprice',
        'discount',
        'size',
        'color',
        'material',
        'status',
        'shape',
        'rim',
        'category',
        'tags',
        'main_image',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }
    public function colors()
    {
        return $this->hasMany(Color::class);
    }
}
