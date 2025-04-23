<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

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

    public function createProduct()
    {
        $categories = Category::all();
        return view('backend.products.create', compact('categories'));
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('backend.products.edit', compact('product', 'categories'));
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

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'size' => $request->size,
            'color' => $request->color,
            'material' => $request->material,
            'shape' => $request->shape,
            'rim' => $request->rim,
            'category' => $request->category,
            'status' => $request->status,
            'tags' => $request->tags,
            'main_image' => $mainImageName,
            'images' => $images,
        ]);

        if ($request->has('categories')) {
            $product->categories()->attach($request->categories);
        }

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
            'status' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Update base fields
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->size = $request->size;
        $product->color = $request->color;
        $product->material = $request->material;
        $product->shape = $request->shape;
        $product->rim = $request->rim;
        $product->category = $request->category;
        $product->status = $request->status;
        $product->tags = $request->tags;

        // Handle main image upload
        if ($request->hasFile('main_image')) {
            // Delete old main image
            if ($product->main_image && file_exists(public_path('uploads/products/' . $product->main_image))) {
                unlink(public_path('uploads/products/' . $product->main_image));
            }

            $image = $request->file('main_image');
            $imageName = 'product_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->main_image = $imageName;
        }

        // Handle gallery images upload
        if ($request->hasFile('images')) {
            $galleryImages = [];

            // Delete old images
            if ($product->images && is_array($product->images)) {
                foreach ($product->images as $oldImage) {
                    $imagePath = public_path('uploads/products/' . $oldImage);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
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

        // Sync categories
        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        } else {
            $product->categories()->detach();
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
