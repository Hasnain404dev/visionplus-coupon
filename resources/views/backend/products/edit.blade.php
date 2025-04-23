@extends('backend.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        </div>
        <form id="productForm" action="{{ route('admin.product.update', $product->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="col-9">
                <div class="content-header d-flex justify-content-between align-items-center">
                    <h2 class="content-title">Edit Product</h2>
                    <button type="submit" form="productForm" class="btn btn-md rounded font-sm hover-up">Update</button>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Basic Information</h4>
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
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Product Specifications</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Color</label>
                                    <input type="text" name="color" class="form-control" value="{{ $product->color }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Material</label>
                                    <input type="text" name="material" class="form-control"
                                        value="{{ $product->material }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Shape</label>
                                    <input type="text" name="shape" class="form-control" value="{{ $product->shape }}">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label">Rim</label>
                                    <input type="text" name="rim" class="form-control" value="{{ $product->rim }}">
                                </div>
                            </div>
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
                                <label class="form-label">Product Status</label>
                                <select name="category" class="form-select">
                                    <option value="New" {{ $product->category == 'New' ? 'selected' : '' }}>New</option>
                                    <option value="Hot Selling"
                                        {{ $product->category == 'Hot Selling' ? 'selected' : '' }}>Hot Selling</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Product Categories</label>
                                <div style="max-height: 200px; overflow-y: auto;">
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
                            <div class="mb-4">
                                <label class="form-label">Tags</label>
                                <input type="text" name="tags" class="form-control" placeholder="Comma separated"
                                    value="{{ $product->tags }}">
                            </div>
                        </div>
                    </div>

                    {{-- Main Image --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Main Image</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <input type="file" name="main_image" id="mainImage" class="form-control">
                                <div class="mt-2">
                                    <img id="mainImagePreview"
                                        src="{{ $product->main_image ? asset('uploads/products/' . $product->main_image) : '#' }}"
                                        alt="Main Image"
                                        style="max-width: 100%; {{ $product->main_image ? '' : 'display:none;' }}" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Gallery Images --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Gallery Images</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <input type="file" name="images[]" id="galleryImages" class="form-control" multiple>
                                <div class="row mt-2" id="galleryPreview">
                                    @if (!empty($product->images) && is_array($product->images))
                                        @foreach ($product->images as $image)
                                            <div class="col-4 mb-2">
                                                <img src="{{ asset('uploads/products/' . $image) }}" alt="Gallery Image"
                                                    style="max-width: 100%; border-radius: 6px;">
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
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

        // Preview Gallery Images
        document.getElementById("galleryImages").addEventListener("change", function(event) {
            const preview = document.getElementById("galleryPreview");
            preview.innerHTML = '';

            if (event.target.files) {
                [...event.target.files].forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'col-4 mb-2';
                        div.innerHTML = `
                            <img src="${e.target.result}"
                                alt="Gallery preview"
                                style="max-width: 100%; border-radius: 6px;">
                        `;
                        preview.appendChild(div);
                    }
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>

@endsection


