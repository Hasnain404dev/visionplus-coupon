@extends('backend.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        </div>
        <form id="productForm" action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')  
            <div class="col-9">
                <div class="content-header d-flex justify-content-between align-items-center">
                    <h2 class="content-title">Edit Product</h2>
                    <button type="submit" form="productForm" class="btn btn-md rounded font-sm hover-up">Publish</button>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Product Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}"
                                    placeholder="Type here" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Description</label>
                                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Price</label>
                                    <input type="number" name="price" class="form-control" step="0.01"
                                        value="{{ $product->price }}" required>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Size</label>
                                    <input type="text" name="size" class="form-control" value="{{ $product->size }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Color</label>
                                    <input type="text" name="color" class="form-control" value="{{ $product->color }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Material</label>
                                    <input type="text" name="material" class="form-control"
                                        value="{{ $product->material }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Shape</label>
                                    <input type="text" name="shape" class="form-control" value="{{ $product->shape }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Rim</label>
                                    <input type="text" name="rim" class="form-control" value="{{ $product->rim }}">
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label">Product Category</label>
                                    <select name="category" class="form-select">
                                        <option value="New">New</option>
                                        <option value="Hot Selling">Hot Selling</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label">Tags</label>
                                    <input type="text" name="tags" class="form-control" placeholder="Comma separated"
                                        value="{{ $product->tags }}">
                                </div>
                            </div>
                        </div>
                    </div> <!-- card end// -->
                </div>
                <div class="col-lg-3">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Upload Product Image</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Main Image</label>
                                <input type="file" name="main_image" id="mainImage" class="form-control">
                                <div class="mt-2">
                                    @if ($product->main_image)
                                        <img id="mainImagePreview"
                                            src="{{ asset('uploads/products/' . $product->main_image) }}" alt="Main Image"
                                            style="max-width: 100%;" />
                                    @else
                                        <img id="mainImagePreview" src="#" alt="Preview"
                                            style="max-width: 100%; display: none;" />
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Upload Product Images</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Gallery Images</label>
                                <input type="file" name="images[]" id="galleryImages" class="form-control" multiple>
                                <div class="row mt-2" id="galleryPreview">
                                    @if (!empty($product->images) && is_array($product->images))
                                        @foreach ($product->images as $image)
                                            <div class="col-4 mb-2">
                                                <img src="{{ asset('uploads/products/' . $image) }}"
                                                    alt="{{ $image }}"
                                                    onerror="this.onerror=null;this.src='{{ asset('images/default.png') }}';"
                                                    style="max-width: 100%; border-radius: 6px;">
                                            </div>
                                        @endforeach
                                    @else
                                        <p>No gallery images available.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

@endsection
