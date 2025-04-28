<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class VirtualTryOnController extends Controller
{
    public function index($product_id)
    {
        $product = Product::findOrFail($product_id);

        // Verify the image exists in public/uploads/products
        $imagePath = public_path('uploads/products/' . $product->main_image);
        if (!file_exists($imagePath)) {
            abort(404, 'Product image not found at: ' . $imagePath);
        }

        return view('virtual-try-on.index', compact('product'));
    }
}
