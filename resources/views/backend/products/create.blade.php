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
                <h2 class="content-title">Add New Product</h2>
                <button type="submit" form="productForm" class="btn btn-md rounded font-sm hover-up">Publish</button>
            </div>
        </div>
        <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Product Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Type here" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Description</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Type here"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Price</label>
                                    <input type="number" name="price" class="form-control" step="0.01" required>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Size</label>
                                    <input type="text" name="size" class="form-control">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Color</label>
                                    <input type="text" name="color" class="form-control">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Material</label>
                                    <input type="text" name="material" class="form-control">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Shape</label>
                                    <input type="text" name="shape" class="form-control">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Product Rim</label>
                                    <input type="text" name="rim" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div> <!-- card end// -->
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
                                    <option value="New">New</option>
                                    <option value="Hot Selling">Hot Selling</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Categories</label>
                                <div class="card">
                                    <div class="card-body" style="max-height: 150px; overflow-y: auto;">
                                        @foreach ($categories as $category)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="categories[]"
                                                    value="{{ $category->id }}" id="category{{ $category->id }}">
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
                                <input type="text" name="tags" class="form-control" placeholder="Comma separated">
                            </div>
                        </div>
                    </div>


                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Upload Product Image</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Main Image</label>
                                <input type="file" name="main_image" id="mainImage" class="form-control">
                                <div class="mt-2">
                                    <img id="mainImagePreview" src="#" alt="Preview"
                                        style="max-width: 100%; display: none;" />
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
                                <div class="row mt-2" id="galleryPreview"></div>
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

        // Preview Multiple Images
        document.getElementById("galleryImages").addEventListener("change", function(event) {
            const input = event.target;
            const previewContainer = document.getElementById("galleryPreview");
            previewContainer.innerHTML = ""; // Clear existing previews

            if (input.files) {
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const col = document.createElement("div");
                        col.classList.add("col-4", "mb-2");
                        const img = document.createElement("img");
                        img.src = e.target.result;
                        img.style.maxWidth = "100%";
                        img.style.borderRadius = "6px";
                        col.appendChild(img);
                        previewContainer.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
@endsection
