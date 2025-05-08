@extends('backend.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        </div>
        <div class="col-9">
            <div class="content-header d-flex justify-content-between align-items-center">
                <h2 class="content-title">Edit Product</h2>
                <button type="submit" form="productForm" class="btn btn-md rounded font-sm hover-up">Update</button>
            </div>
        </div>
        <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Product Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}" placeholder="Type here" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Description</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Type here">{{ $product->description }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Long Description</label>
                                <textarea name="longDescription" class="form-control" rows="4" placeholder="Type here">{{ $product->longDescription }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Price</label>
                                    <input type="number" name="price" class="form-control" id="productPrice"
                                        step="0.01" value="{{ $product->price }}" required>
                                </div>

                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Discount Price</label>
                                    <input type="number" name="discountprice" class="form-control" id="discountPrice"
                                        step="0.01" value="{{ $product->discountprice }}" >
                                </div>

                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Discount %</label>
                                    <input type="number" name="discount" class="form-control" id="discountPercentage"
                                        step="0.01" value="{{ $product->discount }}" readonly>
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
                                    <input type="text" name="material" class="form-control" value="{{ $product->material }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Shape</label>
                                    <input type="text" name="shape" class="form-control" value="{{ $product->shape }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Rim</label>
                                    <input type="text" name="rim" class="form-control" value="{{ $product->rim }}">
                                </div>
                            </div>
                        </div>
                    </div> <!-- card end// -->

                    <!-- Color Variations Section -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Color Variations</h4>
                        </div>
                        <div class="card-body">
                            <div id="colorInputs">
                                @foreach($product->colors as $color)
                                <div class="color-field-group mb-3 p-3 border rounded">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Color Name</label>
                                                <input type="text" name="existing_color_name[{{ $color->id }}]" class="form-control"
                                                    value="{{ $color->color_name }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Color Image</label>
                                                <input type="file" name="existing_color_image[{{ $color->id }}]" class="form-control">
                                                @if($color->image)
                                                    <div class="mt-2">
                                                        <img src="{{ asset('uploads/products/colors/' . $color->image) }}"
                                                            alt="{{ $color->color_name }}" style="max-width: 100px;">
                                                        <input type="hidden" name="existing_color_image_old[{{ $color->id }}]" value="{{ $color->image }}">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-color mt-2"
                                        data-color-id="{{ $color->id }}">Remove</button>
                                    <input type="hidden" name="existing_color_ids[]" value="{{ $color->id }}">
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-info" id="addColor">Add New Color</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Categories</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label">Product status</label>
                                <select name="status" class="form-select">
                                    <option value="Featured" {{ $product->status == 'Featured' ? 'selected' : '' }}>Featured</option>
                                    <option value="Popular" {{ $product->status == 'Popular' ? 'selected' : '' }}>Popular</option>
                                    <option value="New" {{ $product->status == 'New' ? 'selected' : '' }}>New</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Categories</label>
                                <div class="card">
                                    <div class="card-body" style="max-height: 150px; overflow-y: auto;">
                                        @foreach ($categories as $category)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="categories[]"
                                                    value="{{ $category->id }}" id="category{{ $category->id }}"
                                                    {{ in_array($category->id, $product->categories->pluck('id')->toArray()) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="category{{ $category->id }}">
                                                    {{ $category->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Tags</label>
                                <input type="text" name="tags" class="form-control" value="{{ $product->tags }}" placeholder="Comma separated">
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Product Image</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Main Image</label>
                                <input type="file" name="main_image" id="mainImage" class="form-control">
                                @if($product->main_image)
                                    <div class="mt-2">
                                        <img id="mainImagePreview" src="{{ asset('uploads/products/' . $product->main_image) }}"
                                            alt="Current Image" style="max-width: 100%;" />
                                        <input type="hidden" name="main_image_old" value="{{ $product->main_image }}">
                                    </div>
                                @else
                                    <div class="mt-2">
                                        <img id="mainImagePreview" src="#" alt="Preview" style="max-width: 100%; display: none;" />
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Stock</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <input type="number" name="stock" placeholder="Number of stock of this project" value="{{ $product->stock }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Preview Main Image
        document.getElementById("mainImage").addEventListener("change", function(event) {
            const input = event.target;
            const preview = document.getElementById("mainImagePreview");

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(input.files[0]);
            }
        });

        // Discount calculation
        function calculateDiscount() {
            const price = parseFloat(document.getElementById('productPrice').value);
            const discountPrice = parseFloat(document.getElementById('discountPrice').value);
            const discountField = document.getElementById('discountPercentage');

            if (!isNaN(price) && !isNaN(discountPrice) && price > 0 && discountPrice <= price) {
                const discount = ((price - discountPrice) / price) * 100;
                discountField.value = discount.toFixed(2);
            } else {
                discountField.value = '';
            }
        }

        document.getElementById('productPrice').addEventListener('input', calculateDiscount);
        document.getElementById('discountPrice').addEventListener('input', calculateDiscount);

        // Dynamic color fields
        document.addEventListener('DOMContentLoaded', function() {
            const colorInputsContainer = document.getElementById('colorInputs');
            const addColorButton = document.getElementById('addColor');

            // Add new color field
            addColorButton.addEventListener('click', function() {
                const colorFieldId = Date.now();

                const colorField = document.createElement('div');
                colorField.className = 'color-field-group mb-3 p-3 border rounded';
                colorField.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Color Name</label>
                                <input type="text" name="new_color_name[]" class="form-control"
                                    placeholder="Enter color name (Red, Green)" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Color Image</label>
                                <input type="file" name="new_color_image[]" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-color mt-2">Remove</button>
                `;

                colorInputsContainer.appendChild(colorField);

                // Add event listener for remove button
                colorField.querySelector('.remove-color').addEventListener('click', function() {
                    colorInputsContainer.removeChild(colorField);
                });
            });

            // Remove existing color fields
            document.querySelectorAll('.remove-color[data-color-id]').forEach(button => {
                button.addEventListener('click', function() {
                    const colorId = this.getAttribute('data-color-id');
                    const colorField = this.closest('.color-field-group');

                    // Add a hidden input to mark this color for deletion
                    const deleteInput = document.createElement('input');
                    deleteInput.type = 'hidden';
                    deleteInput.name = 'deleted_color_ids[]';
                    deleteInput.value = colorId;
                    colorInputsContainer.appendChild(deleteInput);

                    // Remove the color field
                    colorInputsContainer.removeChild(colorField);
                });
            });
        });
    </script>
@endsection
