<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class VirtualTryOnController extends Controller
{
    public function index($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('virtual-try-on.index', compact('product'));
    }
}