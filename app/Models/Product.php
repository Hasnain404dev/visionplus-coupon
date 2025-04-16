<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'size', 'color', 'material',
        'shape', 'rim', 'category', 'tags', 'main_image', 'images'
    ];

    protected $casts = [
        'images' => 'array',
    ];

}
