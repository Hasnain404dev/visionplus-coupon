<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PopupProduct;

class PopupProductController extends Controller
{
    public function getActivePopup()
    {
        $popupProduct = PopupProduct::where('is_active', true)
            ->where('offer_ends_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json($popupProduct);
    }

    // Admin methods
    public function index()
    {
        $products = PopupProduct::all();
        return view('admin.popups.index', compact('products'));
    }

    public function create()
    {
        return view('admin.popups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'new_price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'offer_link' => 'required|url',
            'offer_ends_at' => 'required|date',
        ]);

        $imagePath = $request->file('image')->store('popup-products', 'public');

        PopupProduct::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'new_price' => $validated['new_price'],
            'old_price' => $validated['old_price'],
            'image_path' => $imagePath,
            'offer_link' => $validated['offer_link'],
            'offer_ends_at' => $validated['offer_ends_at'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('popup-products.index')->with('success', 'Popup product created successfully.');
    }
}
