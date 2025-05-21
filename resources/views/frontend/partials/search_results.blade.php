{{-- resources/views/frontend/partials/search_results.blade.php --}}
@if($results->count() > 0)
    <div class="mega-search-results">
        <div class="row">
            @foreach($results->take(8) as $product)
                <div class="col-md-3">
                    <div class="search-product-card">
                        <a href="{{ route('frontend.productDetail', $product->slug) }}">
                            <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" class="img-fluid">
                            <h5>{{ $product->name }}</h5>
                            <div class="price">${{ number_format($product->price, 2) }}</div>
                            @if($product->category)
                                <div class="category-badge">{{ $product->category->name }}</div>
                            @endif
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        @if($results->count() > 8)
            <div class="text-center mt-3">
                <a href="#" class="view-all-results">View all {{ $results->count() }} results</a>
            </div>
        @endif
    </div>
@else
    <div class="no-results-found">
        <i class="fas fa-search"></i>
        <p>No products found for your search</p>
    </div>
@endif
