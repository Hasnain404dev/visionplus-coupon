<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function products(Request $request)
    {
        $query = Product::latest();

        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('category', $request->status);
        }

        // Date filter
        if ($request->has('date_filter') && !empty($request->date_filter)) {
            $date = $request->date_filter;
            $query->whereMonth('created_at', date('m', strtotime($date)))
                  ->whereYear('created_at', date('Y', strtotime($date)));
        }

        $products = $query->paginate(10);

        return view('backend.products.index', compact('products'));
    }

    public function createProduct(){
        return view('backend.products.create');
    }

    public function editProduct($id){
        $product = Product::findOrFail($id);
        return view('backend.products.edit', compact('product'));
    }

    public function productStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'main_image' => 'nullable|image',
            'images.*' => 'nullable|image',
        ]);

        // Upload main image
        $mainImageName = null;
        if ($request->hasFile('main_image')) {
            $mainImage = $request->file('main_image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('uploads/products'), $mainImageName);
        }

        // Upload multiple images
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products'), $imageName);
                $images[] = $imageName;
            }
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'size' => $request->size,
            'color' => $request->color,
            'material' => $request->material,
            'shape' => $request->shape,
            'rim' => $request->rim,
            'category' => $request->category,
            'tags' => $request->tags,
            'main_image' => $mainImageName,
            'images' => $images,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product added successfully!');
    }


    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'shape' => 'nullable|string|max:100',
            'rim' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Update basic fields
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'size' => $request->size,
            'color' => $request->color,
            'material' => $request->material,
            'shape' => $request->shape,
            'rim' => $request->rim,
            'category' => $request->category,
            'tags' => $request->tags,
        ]);

        // Handle main image upload
        if ($request->hasFile('main_image')) {
            // Delete old main image if exists
            if ($product->main_image && file_exists(public_path('uploads/products/' . $product->main_image))) {
                unlink(public_path('uploads/products/' . $product->main_image));
            }

            $image = $request->file('main_image');
            $imageName = 'product_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->main_image = $imageName;
        }

        // Handle gallery images upload
        if ($request->hasFile('images')) {
            $galleryImages = [];

            // Delete old gallery images if they exist
            if ($product->images && is_array($product->images)) {
                foreach ($product->images as $oldImage) {
                    if (file_exists(public_path('uploads/products/' . $oldImage))) {
                        unlink(public_path('uploads/products/' . $oldImage));
                    }
                }
            }

            foreach ($request->file('images') as $image) {
                $imageName = 'gallery_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/products'), $imageName);
                $galleryImages[] = $imageName;
            }

            $product->images = $galleryImages;
        }

        $product->save();

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        // Delete main image if exists
        if ($product->main_image && file_exists(public_path('uploads/products/' . $product->main_image))) {
            unlink(public_path('uploads/products/' . $product->main_image));
        }

        // Delete gallery images if exist
        if ($product->images && is_array($product->images)) {
            foreach ($product->images as $image) {
                if (file_exists(public_path('uploads/products/' . $image))) {
                    unlink(public_path('uploads/products/' . $image));
                }
            }
        }

        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }
}

