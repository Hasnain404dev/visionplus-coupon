@if($products->count())
    <div class="search-results-container">
        @foreach($products as $product)
            <a href="{{ route('frontend.productDetail', $product->slug) }}" class="search-result-item d-flex p-2 border-bottom">
                <div class="product-image-wrapper me-2" style="width: 50px;">
                    @if($product->main_image)
                        <img src="{{ asset('uploads/products/' . $product->main_image) }}" alt="{{ $product->name }}" style="width: 100%; height: auto;">
                    @endif
                </div>
                <div class="product-info-wrapper">
                    <h6 class="product-title mb-1">{{ $product->name }}</h6>
                    <div class="product-price text-muted">Rs {{ number_format($product->price, 2) }}</div>
                </div>
            </a>
        @endforeach
    </div>
@else
    <div class="no-results-found p-2 text-center text-muted">No products found</div>
@endif
