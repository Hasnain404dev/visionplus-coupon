@extends('frontend.layouts.app')

@section('content')
    <main class="main">

        {{-- popup section --}}

        @if ($activePopup)
            <!-- Modal -->
            <div class="modal fade custom-modal" id="onloadModal" tabindex="-1" aria-labelledby="onloadModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="modal-body">
                            <div class="deal" style="background-image: url('{{ asset($activePopup->image_path) }}')">
                                <div class="deal-top">
                                    <h2 class="text-brand">{{ $activePopup->title }}</h2>
                                    <h5>{{ $activePopup->description }}</h5>
                                </div>
                                <div class="deal-content">
                                    <div class="product-price">
                                        <span class="new-price fw-bold">Just {{ $activePopup->new_price }} PKR!</span>
                                        @if ($activePopup->old_price)
                                            <span class="old-price fw-bold">{{ $activePopup->old_price }}/-</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="deal-bottom">
                                    <p>Hurry Up! Offer End In:</p>
                                    <div class="deals-countdown"
                                        data-countdown="{{ $activePopup->offer_ends_at->format('Y/m/d H:i:s') }}"></div>
                                    <a href="{{ $activePopup->offer_link }}" class="btn hover-up">Shop Now <i
                                            class="fi-rs-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Show the modal when page loads if it exists
                document.addEventListener('DOMContentLoaded', function() {
                    if (document.getElementById('onloadModal')) {
                        var modal = new bootstrap.Modal(document.getElementById('onloadModal'));
                        modal.show();
                    }
                });
            </script>
        @endif


        {{-- slider section --}}
        <section class="home-slider position-relative pt-50">
            <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">
                @foreach ($sliders as $slider)
                    <div class="single-hero-slider single-animation-wrap">
                        <div class="container">
                            <div class="row align-items-center slider-animated-1">
                                <div class="col-lg-4 col-md-5 col-sm-12">
                                    <div class="hero-slider-content-2">
                                        @if ($slider->heading)
                                            <h4 class="animated">{{ $slider->heading }}</h4>
                                        @endif
                                        @if ($slider->sub_heading)
                                            <h2 class="animated fw-900 text-7">{{ $slider->sub_heading }}</h2>
                                        @endif
                                        <p class="animated overflow-hidden">
                                            {{ $slider->paragraph }}
                                        </p>
                                        @if ($slider->button_name && $slider->button_link)
                                            <a class="animated btn btn-brush btn-brush-3"
                                                href="{{ $slider->button_link }}">
                                                {{ $slider->button_name }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-7 col-sm-12">
                                    <div class="single-slider-img single-slider-img-1">
                                        <img class="animated slider-1-1" src="{{ asset($slider->image) }}"
                                            alt="{{ $slider->heading }}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="slider-arrow hero-slider-1-arrow"></div>
        </section>

        {{-- featured section --}}
        <section class="featured section-padding position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-1.png" alt="" />
                            <h4 class="bg-1">Free Shipping</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-2.png" alt="" />
                            <h4 class="bg-3">Online Order</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-3.png" alt="" />
                            <h4 class="bg-2">Save Money</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-4.png" alt="" />
                            <h4 class="bg-4">Promotions</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-5.png" alt="" />
                            <h4 class="bg-5">Happy Sell</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="frontend/assets/imgs/theme/icons/feature-6.png" alt="" />
                            <h4 class="bg-6">24/7 Support</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- product section --}}
        <section class="product-tabs section-padding position-relative wow fadeIn animated">
            <div class="bg-square"></div>
            <div class="container">
                <div class="tab-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one"
                                type="button" role="tab" aria-controls="tab-one" aria-selected="true">
                                Featured
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="nav-tab-two" data-bs-toggle="tab" data-bs-target="#tab-two"
                                type="button" role="tab" aria-controls="tab-two" aria-selected="false">
                                Popular
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="nav-tab-three" data-bs-toggle="tab" data-bs-target="#tab-three"
                                type="button" role="tab" aria-controls="tab-three" aria-selected="false">
                                New added
                            </button>
                        </li>
                    </ul>
                    <a href="{{ route('frontend.shop') }}" class="view-more d-none d-md-flex">View More<i
                            class="fi-rs-angle-double-small-right"></i></a>
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            @foreach ($featuredProducts as $product)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <!-- updated card for product -->
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('frontend.productDetail', $product) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                        alt="{{ $product->name }}" />

                                                    @if ($product->colors->isNotEmpty() && $product->colors[0]->image)
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/colors/' . $product->colors[0]->image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @else
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Quick view" class="action-btn hover-up quick-view-btn"
                                                    href="{{ route('frontend.quick-view', $product) }}"
                                                    data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                                    data-product-id="{{ $product->id }}">
                                                    <i class="fi-rs-eye"></i>
                                                </a>
                                                <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                                    href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                    <i class="fi-rs-heart"></i>
                                                </a>
                                                <form id="add-to-wishlist-{{ $product->id }}"
                                                    action="{{ route('frontend.addToWishList', $product) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                            @if ($product->virtual_try_on_image)
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">
                                                        <a aria-label="" class=""
                                                            href="{{ route('virtual.try.on', $product->slug) }}">Try
                                                            On</a></span>
                                                </div>
                                            @endif
                                            @if ($product->discount)
                                                <div class="product-badges product-badges-positionTwo product-badges-mrg">
                                                    <span class="hot">{{ $product->discount }}% Off</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="shop-grid-right.html">
                                                    {{ $product->categories->pluck('name')->implode(', ') }}
                                                </a>
                                            </div>
                                            <h2>
                                                <a
                                                    href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}</a>
                                            </h2>
                                            {{-- <span>{{ $product->discount }}% off</span> --}}

                                            <div class="product-price">
                                                <span>{{ $product->discountprice ?? $product->price }}</span>
                                                @if ($product->discountprice)
                                                    <span class="old-price">{{ $product->price }}</span>
                                                @endif
                                            </div>
                                            <div class="product-action-1 show">
                                                <a aria-label="Add To Cart" class="action-btn hover-up"
                                                    href="{{ route('frontend.productDetail', $product) }}"><i
                                                        class="fi-rs-shopping-bag-add"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!-- updated card for product end -->
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab one (Featured)-->
                    <div class="tab-pane fade" id="tab-two" role="tabpanel" aria-labelledby="tab-two">
                        <div class="row product-grid-4">
                            @foreach ($popularProducts as $product)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <!-- updated card for product -->
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('frontend.productDetail', $product) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                        alt="{{ $product->name }}" />

                                                    @if ($product->colors->isNotEmpty() && $product->colors[0]->image)
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/colors/' . $product->colors[0]->image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @else
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Quick view" class="action-btn hover-up quick-view-btn"
                                                    href="{{ route('frontend.quick-view', $product) }}"
                                                    data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                                    data-product-id="{{ $product->id }}">
                                                    <i class="fi-rs-eye"></i>
                                                </a>
                                                <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                                    href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                    <i class="fi-rs-heart"></i>
                                                </a>
                                                <form id="add-to-wishlist-{{ $product->id }}"
                                                    action="{{ route('frontend.addToWishList', $product) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                            @if ($product->virtual_try_on_image)
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">
                                                        <a aria-label="" class=""
                                                            href="{{ route('virtual.try.on', $product->slug) }}">Try
                                                            On</a></span>
                                                </div>
                                            @endif

                                            @if ($product->discount)
                                                <div class="product-badges product-badges-positionTwo product-badges-mrg">
                                                    <span class="hot">{{ $product->discount }}% Off</span>
                                                </div>
                                            @endif

                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="shop-grid-right.html">
                                                    {{ $product->categories->pluck('name')->implode(', ') }}
                                                </a>
                                            </div>
                                            <h2>
                                                <a href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}
                                                </a>
                                            </h2>
                                            {{-- <span>{{ $product->discount }}% off</span> --}}

                                            <div class="product-price">
                                                <span>{{ $product->discountprice ?? $product->price }}</span>
                                                @if ($product->discountprice)
                                                    <span class="old-price">{{ $product->price }} </span>
                                                @endif
                                            </div>
                                            <div class="product-action-1 show">
                                                <a aria-label="Add To Cart" class="action-btn hover-up"
                                                    href="{{ route('frontend.productDetail', $product) }}"><i
                                                        class="fi-rs-shopping-bag-add"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab two (Popular)-->
                    <div class="tab-pane fade" id="tab-three" role="tabpanel" aria-labelledby="tab-three">
                        <div class="row product-grid-4">
                            @foreach ($newProducts as $product)
                                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <!-- updated card for product -->
                                    <div class="product-cart-wrap mb-30">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{ route('frontend.productDetail', $product) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                        alt="{{ $product->name }}" />

                                                    @if ($product->colors->isNotEmpty() && $product->colors[0]->image)
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/colors/' . $product->colors[0]->image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @else
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Quick view" class="action-btn hover-up quick-view-btn"
                                                    href="{{ route('frontend.quick-view', $product) }}"
                                                    data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                                    data-product-id="{{ $product->id }}">
                                                    <i class="fi-rs-eye"></i>
                                                </a>
                                                <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                                    href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                    <i class="fi-rs-heart"></i>
                                                </a>
                                                <form id="add-to-wishlist-{{ $product->id }}"
                                                    action="{{ route('frontend.addToWishList', $product) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                            @if ($product->virtual_try_on_image)
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">
                                                        <a aria-label="" class=""
                                                            href="{{ route('virtual.try.on', $product->slug) }}">Try
                                                            On</a></span>
                                                </div>
                                            @endif
                                            @if ($product->discount)
                                                <div class="product-badges product-badges-positionTwo product-badges-mrg">
                                                    <span class="hot">{{ $product->discount }}% Off</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="shop-grid-right.html">
                                                    {{ $product->categories->pluck('name')->implode(', ') }}
                                                </a>
                                            </div>
                                            <h2>
                                                <a
                                                    href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}</a>
                                            </h2>
                                            {{-- <span>{{ $product->discount }}% off</span> --}}

                                            <div class="product-price">
                                                <span>{{ $product->discountprice ?? $product->price }}</span>
                                                @if ($product->discountprice)
                                                    <span class="old-price">{{ $product->price }}</span>
                                                @endif
                                            </div>
                                            <div class="product-action-1 show">
                                                <a aria-label="Add To Cart" class="action-btn hover-up"
                                                    href="{{ route('frontend.productDetail', $product) }}"><i
                                                        class="fi-rs-shopping-bag-add"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab three (New added)-->
                </div>
                <!--End tab-content-->
            </div>
        </section>

        <section class="banner-2 section-padding pb-0">
            <div class="container">
                <div class="banner-img banner-big wow fadeIn animated f-none">
                    <img src="frontend/assets/imgs/banner/banner-4.png" alt="" />
                    <div class="banner-text d-md-block d-none">
                        <h4 class="mb-15 mt-40 text-brand">Dummay Data</h4>
                        <h1 class="fw-600 mb-20">
                            This is Demo Image <br />Demo poster laga h replace nhi krna
                            kuch b
                        </h1>
                        <a href="shop-grid-right.html" class="btn">Learn More <i class="fi-rs-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="popular-categories section-padding mt-15 mb-25">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>Popular</span> Categories</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows">
                    </div>
                    <div class="carausel-6-columns" id="carausel-6-columns">
                        @foreach ($popularProducts as $product)
                            <div class="card-1">
                                <figure class="img-hover-scale overflow-hidden">
                                    <a href="{{ route('frontend.productDetail', $product) }}"><img
                                            src="{{ asset('uploads/products/' . $product->main_image) }}"
                                            alt="" /></a>
                                </figure>
                                <h5><a href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}</a>
                                </h5>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

        <section class="banners mb-15">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="frontend/assets/imgs/banner/banner-1.png" alt="" />
                            <div class="banner-text">
                                <span>Elevating Your Style</span>
                                <h4>Strong Look<br />Eyeglasses for Men</h4>
                                <a href="shop-fullwidth.html">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="frontend/assets/imgs/banner/banner-2.png" alt="" />
                            <div class="banner-text">
                                <span>Beauty Meets Clarity</span>
                                <h4>Bright Style<br />Eyeglasses for Women</h4>
                                <a href="shop-fullwidth.html">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-md-none d-lg-flex">
                        <div class="banner-img wow fadeIn animated mb-sm-0">
                            <img src="frontend/assets/imgs/banner/banner-3.png" alt="" />
                            <div class="banner-text">
                                <span>New Arrivals</span>
                                <h4>Fun & Clear<br />Eyeglasses for Kids</h4>
                                <a href="shop-fullwidth.html">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>New</span> Arrivals</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-2-arrows">
                    </div>
                    <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-columns-2">
                        @foreach ($newProducts as $product)
                            <div class="product-cart-wrap small hover-up">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="{{ route('frontend.productDetail', $product) }}">
                                            <img class="default-img"
                                                src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                alt="{{ $product->name }}" />

                                            @if ($product->colors->isNotEmpty() && $product->colors[0]->image)
                                                <img class="hover-img"
                                                    src="{{ asset('uploads/products/colors/' . $product->colors[0]->image) }}"
                                                    alt="{{ $product->name }}" />
                                            @else
                                                <img class="hover-img"
                                                    src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                    alt="{{ $product->name }}" />
                                            @endif
                                        </a>
                                    </div>
                                    <div class="product-action-1">
                                        <a aria-label="Quick view" class="action-btn hover-up quick-view-btn"
                                            href="{{ route('frontend.quick-view', $product) }}" data-bs-toggle="modal"
                                            data-bs-target="#quickViewModal" data-product-id="{{ $product->id }}">
                                            <i class="fi-rs-eye"></i>
                                        </a>
                                        <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                            href="javascript:void(0);"
                                            onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                            <i class="fi-rs-heart"></i>
                                        </a>
                                        <form id="add-to-wishlist-{{ $product->id }}"
                                            action="{{ route('frontend.addToWishList', $product) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                    <div class="product-badges product-badges-position product-badges-mrg">
                                        <span class="hot">{{ $product->status }}</span>
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <h2>
                                        <a
                                            href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}</a>
                                    </h2>
                                    {{-- <div class="rating-result" title="90%">
                                        <span> </span>
                                    </div> --}}
                                    <div class="product-price">
                                        <div class="product-price">
                                            <span>{{ $product->discountprice ?? $product->price }}</span>
                                            @if ($product->discountprice)
                                                <span class="old-price">{{ $product->price }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="deals section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 deal-co">
                        <div class="deal wow fadeIn animated mb-md-4 mb-sm-4 mb-lg-0"
                            style="
                                  background-image: url('frontend/assets/imgs/banner/menu-banner-7.jpg');
                                ">
                            <div class="deal-bottom">

                                <a href="shop-grid-right.html" class=""></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 deal-co">
                        <div class="deal wow fadeIn animated"
                            style="
                                  background-image: url('frontend/assets/imgs/banner/menu-banner-8.jpg');
                                ">
                            <!-- <div class="deal-top">
                                                                                                                                <h2 class="text-brand">Men Clothing</h2>
                                                                                                                                <h5>Shirt & Bag</h5>
                                                                                                                            </div> -->
                            <!-- <div class="deal-content">
                                                                                                                                <h6 class="product-title"><a href="shop-product-full.html">Try something new on
                                                                                                                                        vacation</a></h6>
                                                                                                                                <div class="product-price"><span class="new-price">$178.00</span><span
                                                                                                                                        class="old-price">$256.99</span></div>
                                                                                                                            </div> -->
                            <div class="deal-bottom">
                                <!-- <p>Hurry Up! Offer End In:</p>
                                                                                                                                <div class="deals-countdown" data-countdown="2026/03/25 00:00:00"></div> -->
                                <!-- <a href="shop-grid-right.html" class="btn hover-up">Shop Now <i
                                                                                                                                        class="fi-rs-arrow-right"></i></a> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <h3 class="section-title mb-20 wow fadeIn animated">
                    <span>Featured</span> Brands
                </h3>
                <div class="carausel-6-columns-cover position-relative wow fadeIn animated">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-3-arrows">
                    </div>
                    <div class="carausel-6-columns text-center" id="carausel-6-columns-3">
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/ziesslogo.jpg" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/privologo.png" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/freshlook.png" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/freshkonlogo.png" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/cooperlogo.jpg" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/optianologo.jpg" alt="" />
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover-brand img-grey-hover"
                                src="frontend/assets/imgs/banner/hi-qlogo.png" alt="" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-grey-9 section-padding">
            <div class="container pt-25 pb-25">
                <div class="heading-tab d-flex">
                    <div class="heading-tab-left wow fadeIn animated">
                        <h3 class="section-title mb-20">
                            <span>Monthly</span> Best Sell
                        </h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 d-none d-lg-flex">
                        <div class="banner-img style-2 wow fadeIn animated">
                            <img src="frontend/assets/imgs/banner/banner-9.jpg" alt="" />
                            <div class="banner-text">
                                <a href="shop-grid-right.html" class="text-white">Shop Now <i
                                        class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-12">
                        <div class="carausel-4-columns-cover arrow-center position-relative">
                            <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow"
                                id="carausel-4-columns-arrows"></div>
                            <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                @foreach ($products as $product)
                                    <div class="product-cart-wrap">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                               <a href="{{ route('frontend.productDetail', $product) }}">
                                                    <img class="default-img"
                                                        src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                        alt="{{ $product->name }}" />

                                                    @if ($product->colors->isNotEmpty() && $product->colors[0]->image)
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/colors/' . $product->colors[0]->image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @else
                                                        <img class="hover-img"
                                                            src="{{ asset('uploads/products/' . $product->main_image) }}"
                                                            alt="{{ $product->name }}" />
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Quick view" class="action-btn hover-up quick-view-btn"
                                                    href="{{ route('frontend.quick-view', $product) }}"
                                                    data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                                    data-product-id="{{ $product->id }}">
                                                    <i class="fi-rs-eye"></i>
                                                </a>
                                                <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                                    href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                    <i class="fi-rs-heart"></i>
                                                </a>
                                                <form id="add-to-wishlist-{{ $product->id }}"
                                                    action="{{ route('frontend.addToWishList', $product) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                            @if ($product->virtual_try_on_image)
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">
                                                        <a aria-label="" class=""
                                                            href="{{ route('virtual.try.on', $product->slug) }}">Try
                                                            On</a></span>
                                                </div>
                                            @endif
                                            {{-- @if ($product->discount)
                                                <div class="product-badges product-badges-positionTwo product-badges-mrg">
                                                    <span class="hot">{{ $product->discount }}% Off</span>
                                                </div>
                                            @endif --}}
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="shop-grid-right.html">
                                                    {{ $product->categories->pluck('name')->implode(', ') }}
                                                </a>
                                            </div>
                                            <h2>
                                                <a
                                                    href="{{ route('frontend.productDetail', $product) }}">{{ $product->name }}</a>
                                            </h2>

                                            <span>{{ $product->discount }} % off</span>

                                            <div class="product-price">
                                                <div class="product-price">
                                                    <span>{{ $product->discountprice ?? $product->price }}</span>
                                                    @if ($product->discountprice)
                                                        <span class="old-price">{{ $product->price }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="product-action-1 show">
                                                <a aria-label="Add To Cart" class="action-btn hover-up"
                                                    href="{{ route('frontend.productDetail', $product) }}"><i
                                                        class="fi-rs-shopping-bag-add"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!--End Col-lg-9-->
                </div>
            </div>
        </section>

        <section class="mb-40 mt-40">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="banner-bg wow fadeIn animated"
                            style="background-image: url('frontend/assets/imgs/banner/banner-8.jpg')">
                            <div class="banner-content">
                                <h5 class="text-grey-4 mb-15">Demo poster</h5>
                                <h2 class="fw-600">
                                    <span class="text-brand">Screen Glasses</span> change with
                                    product poster
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
