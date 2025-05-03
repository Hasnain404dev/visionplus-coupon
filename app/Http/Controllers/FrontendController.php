<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Product;

class FrontendController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('order', 'asc')->get();

        $featuredProducts = Product::where('status', 'featured')->get();
        $popularProducts = Product::where('status', 'popular')->get();
        $newProducts = Product::where('status', 'new')->get();
        $products = Product::all();

        return view('frontend.index', compact(
            'sliders',
            'featuredProducts',
            'popularProducts',
            'newProducts',
            'products'
        ));
    }

    public function perchaseGuide()
    {
        return view('frontend.perchaseGuide');
    }
}
