@extends('frontend.layouts.app')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontend.home') }}" rel="nofollow">Home</a>
                    <span></span>
                    @if ($product->categories->isNotEmpty())
                        {{ $product->categories->first()->name }}
                    @else
                        Products
                    @endif
                    <span></span> {{ $product->name }}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-detail accordion-detail">
                            <div class="row mb-50">
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-gallery">
                                        <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                        <!-- MAIN SLIDES -->
                                        <div class="product-image-slider">
                                            <figure class="border-radius-10">
                                                <img src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                    alt="{{ $product->name }}">
                                            </figure>
                                            @if ($product->colors->isNotEmpty())
                                                @foreach ($product->colors as $color)
                                                    @if ($color->image)
                                                        <figure class="border-radius-10">
                                                            <img src="{{ asset('uploads/products/colors/' . $color->image) }}"
                                                                alt="{{ $product->name }} - {{ $color->color_name }}">
                                                        </figure>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                        <!-- THUMBNAILS -->
                                        <div class="slider-nav-thumbnails">
                                            <div><img src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                    alt="{{ $product->name }}"></div>
                                            @if ($product->colors->isNotEmpty())
                                                @foreach ($product->colors as $color)
                                                    @if ($color->image)
                                                        <div><img
                                                                src="{{ asset('uploads/products/colors/' . $color->image) }}"
                                                                alt="{{ $product->name }} - {{ $color->color_name }}">
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-info">
                                        <h2 class="title-detail">{{ $product->name }}</h2>
                                        <div class="clearfix product-price-cover">
                                            <div class="product-price primary-color float-left">
                                                <ins><span class="text-brand">Rs
                                                        {{ $product->discountprice ?? $product->price }}</span></ins>
                                                @if ($product->discountprice)
                                                    <ins><span class="old-price font-md ml-15">Rs
                                                            {{ $product->price }}</span></ins>
                                                    <span class="save-price font-md color3 ml-15">{{ $product->discount }}%
                                                        Off</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                        <div class="short-desc mb-30">
                                            <p>{{ $product->description }}</p>
                                        </div>
                                        <div class="product_sort_info font-xs mb-30">
                                            <ul>
                                                <li class="mb-10"><i class="fi-rs-crown mr-5"></i> 1 Year AL Jazeera Brand
                                                    Warranty</li>
                                                <li class="mb-10"><i class="fi-rs-refresh mr-5"></i> 30 Day Return Policy
                                                </li>
                                                <li><i class="fi-rs-credit-card mr-5"></i> Cash on Delivery available</li>
                                            </ul>
                                        </div>
                                        @if ($product->colors->isNotEmpty())
                                            <div class="attr-detail attr-color mb-15">
                                                <strong class="mr-10">Color</strong>
                                                <ul class="list-filter color-filter">
                                                    @foreach ($product->colors as $color)
                                                        <li><a href="#" data-color="{{ $color->color_name }}"><span
                                                                    class="product-color-{{ strtolower($color->color_name) }}"></span></a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                        <div class="detail-extralink" style="display: flex;">
                                            <div class="detail-qty border radius">
                                                <a href="#" class="qty-down"><i
                                                        class="fi-rs-angle-small-down"></i></a>
                                                <span class="qty-val">1</span>
                                                <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                            </div>
                                            <div class="product-extra-link2">
                                                <button type="button" class="button button-add-to-cart add-to-cart-btn"
                                                    data-product-id="{{ $product->id }}">Add to cart</button>
                                                <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                                    href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();"><i
                                                        class="fi-rs-heart"></i></a>

                                                <form id="add-to-wishlist-{{ $product->id }}"
                                                    action="{{ route('frontend.addToWishList', $product) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                        </div>
                                        <div class="selec-btns" style="display: flex; gap: 10px; flex-wrap: wrap;">
                                            <a class="select-lens"
                                                href="{{ route('prescription.show', $product->id) }}">Select
                                                Lens</a>
                                            <a class="select-lens"
                                                href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20want%20to%20place%20an%20order%20for%20{{ urlencode($product->name) }}.%20Please%20assist%20me.">Order
                                                On WhatsApp</a>
                                        </div>
                                        <ul class="product-meta font-xs color-grey mt-50">
                                            <li class="mb-5">SKU: <a href="#">{{ $product->id }}</a></li>
                                            <li class="mb-5">Categories:
                                                @foreach ($product->categories as $category)
                                                    <a href="#" rel="tag">{{ $category->name }}</a>
                                                    @if (!$loop->last)
                                                        ,
                                                    @endif
                                                @endforeach
                                            </li>
                                            <li>Availability:
                                                @if ($product->stock > 0)
                                                    <span class="in-stock text-success ml-5">{{ $product->stock }} Items In
                                                        Stock</span>
                                                @else
                                                    <span class="out-of-stock text-danger ml-5">Out of Stock</span>
                                                @endif
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-10 m-auto entry-main-content">
                                    <h2 class="section-title style-1 mb-30">Description</h2>
                                    <div class="description mb-50">
                                        {{ $product->longDescription ?? $product->description }}
                                    </div>

                                    <h3 class="section-title style-1 mb-30">Additional info</h3>
                                    <table class="font-md mb-30">
                                        <tbody>
                                            <tr class="weight-wo-wheels">
                                                <th>Shape</th>
                                                <td>
                                                    <p>{{ $product->shape }}</p>
                                                </td>
                                            </tr>
                                            <tr class="weight-capacity">
                                                <th>Rim</th>
                                                <td>
                                                    <p>{{ $product->rim }}</p>
                                                </td>
                                            </tr>
                                            <tr class="width">
                                                <th>Material</th>
                                                <td>
                                                    <p>{{ $product->material }}</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_color">
                                                <th>Product Color</th>
                                                <td>
                                                    <p>{{ $product->color }}</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_color">
                                                <th>Product Colors</th>
                                                <td>
                                                    <p>{{ $product->colors->pluck('color_name')->implode(', ') }}</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_size">
                                                <th>Size</th>
                                                <td>
                                                    <p>{{ $product->size }}</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <h3 class="section-title style-1 mb-30 mt-30">Reviews
                                        ({{ $product->approvedReviews->count() }})</h3>
                                    <!--Comments-->
                                    <div class="comments-area style-2">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <h4 class="mb-30">Customer Reviews
                                                    ({{ $product->approvedReviews->count() }})</h4>
                                                <div class="comment-list">
                                                    @forelse($product->approvedReviews as $review)
                                                        <div class="single-comment justify-content-between d-flex">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    <img src="{{ asset('frontend/assets/imgs/page/avatar-6.jpg') }}"
                                                                        alt="{{ $review->name }}">
                                                                    <h6><a href="#">{{ $review->name }}</a></h6>
                                                                    <p class="font-xxs">
                                                                        {{ $review->created_at->format('M Y') }}</p>
                                                                </div>
                                                                <div class="desc">
                                                                    <div class="product-rate d-inline-block">
                                                                        <div class="product-rating"
                                                                            style="width:{{ $review->rating * 20 }}%">
                                                                        </div>
                                                                    </div>
                                                                    <p>{{ $review->comment }}</p>

                                                                    @if ($review->images->count() > 0)
                                                                        <div class="review-images mt-2">
                                                                            <div class="row">
                                                                                @foreach ($review->images as $image)
                                                                                    <div
                                                                                        class="col-md-3 col-sm-4 col-6 mb-2">
                                                                                        <a href="{{ asset('uploads/reviews/' . $image->image) }}"
                                                                                            target="_blank">
                                                                                            <img src="{{ asset('uploads/reviews/' . $image->image) }}"
                                                                                                alt="Review Image"
                                                                                                class="img-fluid rounded w-100">
                                                                                        </a>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    @endif

                                                                    <div class="d-flex justify-content-between">
                                                                        <div class="d-flex align-items-center">
                                                                            <p class="font-xs mr-30">
                                                                                {{ $review->created_at->format('F d, Y \a\t g:i a') }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <p>No reviews yet. Be the first to review this product!</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--comment form-->
                                    <div class="comment-form">
                                        <h4 class="mb-15">Add a review</h4>
                                        <div class="product-rate d-inline-block mb-30">
                                            <div class="product-rating" style="width:80%"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-8 col-md-12">
                                                <form class="form-contact comment_form"
                                                    action="{{ route('frontend.review.store', $product) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9"
                                                                    placeholder="Write Comment" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <input class="form-control" name="name" id="name"
                                                                    type="text" placeholder="Name" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <input class="form-control" name="email" id="email"
                                                                    type="email" placeholder="Email" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label for="rating">Rating</label>
                                                                <select class="form-control" name="rating"
                                                                    id="rating" required>
                                                                    <option value="">Select Rating</option>
                                                                    <option value="5">5 Stars - Excellent</option>
                                                                    <option value="4">4 Stars - Very Good</option>
                                                                    <option value="3">3 Stars - Good</option>
                                                                    <option value="2">2 Stars - Fair</option>
                                                                    <option value="1">1 Star - Poor</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label for="review_images">Upload Images (Optional)</label>
                                                                <input class="form-control" name="review_images[]"
                                                                    id="review_images" type="file" accept="image/*"
                                                                    multiple>
                                                                <small class="text-muted">You can select multiple
                                                                    images</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="submit" class="button button-contactForm">Submit
                                                            Review</button>
                                                    </div>
                                                    @if (session('success'))
                                                        <div class="alert alert-success mt-3">
                                                            {{ session('success') }}
                                                        </div>
                                                    @endif
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-60">
                                <div class="col-12">
                                    <h3 class="section-title style-1 mb-30">Related products</h3>
                                </div>
                                <div class="col-12">
                                    <div class="row related-products">
                                        @foreach ($relatedProducts as $relatedProduct)
                                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                                <div class="product-cart-wrap small hover-up">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="{{ route('frontend.productDetail', $relatedProduct) }}"
                                                                tabindex="0">
                                                                <img class="default-img"
                                                                    src="{{ asset('uploads/products/' . $relatedProduct->main_image) }}"
                                                                    alt="{{ $relatedProduct->name }}">
                                                            </a>
                                                        </div>
                                                        <div class="product-action-1">
                                                            <a aria-label="Quick view" class="action-btn small hover-up"
                                                                href="{{ route('frontend.quick-view', $relatedProduct) }}"
                                                                data-bs-toggle="modal" data-bs-target="#quickViewModal"><i
                                                                    class="fi-rs-search"></i></a>
                                                            <a aria-label="Add To Wishlist"
                                                                class="action-btn small hover-up"
                                                                href="shop-wishlist.html" tabindex="0"><i
                                                                    class="fi-rs-heart"></i></a>
                                                        </div>
                                                        <div
                                                            class="product-badges product-badges-position product-badges-mrg">
                                                            @if ($relatedProduct->status == 'featured')
                                                                <span class="hot">Featured</span>
                                                            @elseif($relatedProduct->status == 'new')
                                                                <span class="new">New</span>
                                                            @elseif($relatedProduct->status == 'popular')
                                                                <span class="best">Popular</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <h2><a href="{{ route('frontend.productDetail', $relatedProduct) }}"
                                                                tabindex="0">{{ $relatedProduct->name }}</a></h2>
                                                        <div class="product-price">
                                                            <span>Rs
                                                                {{ $relatedProduct->discountprice ?? $relatedProduct->price }}</span>
                                                            @if ($relatedProduct->discountprice)
                                                                <span class="old-price">Rs
                                                                    {{ $relatedProduct->price }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        $(document).ready(function() {
            // Initialize product image slider
            $('.product-image-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: false,
                asNavFor: '.slider-nav-thumbnails',
            });

            $('.slider-nav-thumbnails').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                asNavFor: '.product-image-slider',
                dots: false,
                focusOnSelect: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fi-rs-angle-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fi-rs-angle-right"></i></button>'
            });
        });
    </script>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Make sure jQuery is loaded
                if (typeof jQuery !== 'undefined') {
                    // Add to cart functionality
                    $('.add-to-cart-btn').on('click', function(e) {
                        e.preventDefault();
                        console.log('Add to cart clicked'); // Debug log

                        const productId = $(this).data('product-id');
                        const quantity = parseInt($('.qty-val').text());
                        const button = $(this);

                        console.log('Product ID:', productId, 'Quantity:', quantity); // Debug log

                        // Show loading state
                        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');

                        $.ajax({
                            url: '{{ route('frontend.addToCart') }}',
                            type: 'POST',
                            data: {
                                product_id: productId,
                                quantity: quantity,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                console.log('Success response:', response); // Debug log
                                if (response.success) {
                                    toastr.success(response.message);
                                    // Update cart count in header
                                    if (response.cart_count !== undefined) {
                                        $('.cart-count').text(response.cart_count);
                                    }
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', status, error); // Debug log
                                console.error('Response:', xhr.responseText); // Debug log
                                let errorMessage = 'Error adding product to cart';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                                toastr.error(errorMessage);
                            },
                            complete: function() {
                                console.log('AJAX complete'); // Debug log
                                button.prop('disabled', false).html('Add to cart');
                            }
                        });
                    });

                    // Quantity buttons
                    $('.qty-up').on('click', function(e) {
                        e.preventDefault();
                        let val = parseInt($('.qty-val').text());
                        $('.qty-val').text(val + 1);
                    });

                    $('.qty-down').on('click', function(e) {
                        e.preventDefault();
                        let val = parseInt($('.qty-val').text());
                        if (val > 1) {
                            $('.qty-val').text(val - 1);
                        }
                    });
                } else {
                    console.error('jQuery is not loaded!');
                }
            });
        </script>
    @endpush
@endsection
