<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>visionplus</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="frontend/assets/imgs/theme/favicon.svg" />
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/main.css') }}" />

</head>

<body>
    <div id="particles-js"></div>

    <!-- Modal -->
    <div class="modal fade custom-modal" id="onloadModal" tabindex="-1" aria-labelledby="onloadModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="deal"
                        style="
                background-image: url('frontend/assets/imgs/banner/menu-banner-7.png');
              ">
                        <div class="deal-top">
                            <!-- Deal of the Day On -->
                            <h2 class="text-brand">Screen Glasses</h2>
                            <h5>Are you spending hours in front of your screens?</h5>
                        </div>
                        <div class="deal-content">
                            <!-- <h6 class="product-title"><a href="shop-fullwidth.html">Are you spending hours in front of your screens?</a></h6> -->
                            <div class="product-price">
                                <span class="new-price fw-bold">Just 2500 PKR!</span><span
                                    class="old-price fw-bold">3500/-</span>
                            </div>
                        </div>

                        <div class="deal-bottom">
                            <p>Hurry Up! Offer End In:</p>
                            <div class="deals-countdown" data-countdown="2026/03/25 00:00:00"></div>
                            <a href="shop-grid-right.html" class="btn hover-up">Shop Now <i
                                    class="fi-rs-arrow-right"></i></a>
                        </div>

                        <!-- <div class="deal-bottom">
                            <p>Hurry Up! Offer End In:</p>
                            <div class="deals-countdown" data-countdown="2025/03/25 00:00:00"><span
                                    class="countdown-section"><span class="countdown-amount hover-up">03</span><span
                                        class="countdown-period"> days </span></span><span
                                    class="countdown-section"><span class="countdown-amount hover-up">02</span><span
                                        class="countdown-period"> hours </span></span><span
                                    class="countdown-section"><span class="countdown-amount hover-up">43</span><span
                                        class="countdown-period"> mins </span></span><span
                                    class="countdown-section"><span class="countdown-amount hover-up">29</span><span
                                        class="countdown-period"> sec </span></span></div>
                            <a href="shop-fullwidth.html" class="btn hover-up">Shop Now <i
                                    class="fi-rs-arrow-right"></i></a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick view -->
    <div class="modal fade custom-modal" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="detail-gallery">
                                <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                <!-- MAIN SLIDES -->
                                <div class="product-image-slider">
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-2.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-1.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-3.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-4.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-5.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-6.jpg" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="frontend/assets/imgs/shop/product-16-7.jpg" alt="product image" />
                                    </figure>
                                </div>
                                <!-- THUMBNAILS -->
                                <div class="slider-nav-thumbnails pl-15 pr-15">
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-3.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-4.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-5.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-6.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-7.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-8.jpg" alt="product image" />
                                    </div>
                                    <div>
                                        <img src="frontend/assets/imgs/shop/thumbnail-9.jpg" alt="product image" />
                                    </div>
                                </div>
                            </div>
                            <!-- End Gallery -->
                            <div class="social-icons single-share">
                                <ul class="text-grey-5 d-inline-block">
                                    <li><strong class="mr-10">Share this:</strong></li>
                                    <li class="social-facebook">
                                        <a href="#"><img
                                                src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                                alt="" /></a>
                                    </li>
                                    <li class="social-twitter">
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                                alt="" /></a>
                                    </li>
                                    <li class="social-instagram">
                                        <a href="#"><img
                                                src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                                alt="" /></a>
                                    </li>
                                    <li class="social-linkedin">
                                        <a href="#"><img
                                                src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                                alt="" /></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="detail-info">
                                <h3 class="title-detail mt-30">
                                    Colorful Pattern Shirts HD450
                                </h3>
                                <!-- <div class="product-detail-rating">
                                    <div class="pro-details-brand">
                                        <span> Brands: <a href="shop-grid-right.html">Bootstrap</a></span>
                                    </div>
                                    <div class="product-rate-cover text-end">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width:90%">
                                            </div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (25 reviews)</span>
                                    </div>
                                </div> -->
                                <div class="clearfix product-price-cover">
                                    <div class="product-price primary-color float-left">
                                        <ins><span class="text-brand">Rs $120.00</span></ins>
                                        <ins><span class="old-price font-md ml-15">$200.00</span></ins>
                                        <span class="save-price font-md color3 ml-15">25% Off</span>
                                    </div>
                                </div>
                                <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                <div class="short-desc mb-30">
                                    <p class="font-sm">
                                        Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                        Aliquam rem officia, corrupti reiciendis minima nisi
                                        modi,!
                                    </p>
                                </div>

                                <div class="attr-detail attr-color mb-15">
                                    <strong class="mr-10">Color</strong>
                                    <ul class="list-filter color-filter">
                                        <li>
                                            <a href="#" data-color="Red"><span
                                                    class="product-color-red"></span></a>
                                        </li>
                                        <li>
                                            <a href="#" data-color="Yellow"><span
                                                    class="product-color-yellow"></span></a>
                                        </li>
                                        <li class="active">
                                            <a href="#" data-color="White"><span
                                                    class="product-color-white"></span></a>
                                        </li>
                                        <li>
                                            <a href="#" data-color="Orange"><span
                                                    class="product-color-orange"></span></a>
                                        </li>
                                        <li>
                                            <a href="#" data-color="Cyan"><span
                                                    class="product-color-cyan"></span></a>
                                        </li>
                                        <li>
                                            <a href="#" data-color="Green"><span
                                                    class="product-color-green"></span></a>
                                        </li>
                                        <li>
                                            <a href="#" data-color="Purple"><span
                                                    class="product-color-purple"></span></a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- <div class="attr-detail attr-size">
                                    <strong class="mr-10">Size</strong>
                                    <ul class="list-filter size-filter font-small">
                                        <li><a href="#">S</a></li>
                                        <li class="active"><a href="#">M</a></li>
                                        <li><a href="#">L</a></li>
                                        <li><a href="#">XL</a></li>
                                        <li><a href="#">XXL</a></li>
                                    </ul>
                                </div> -->
                                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                <div class="detail-extralink">
                                    <div class="detail-qty border radius">
                                        <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                        <span class="qty-val">1</span>
                                        <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                    </div>
                                    <div class="product-extra-link2">
                                        <button type="submit" class="button button-add-to-cart">
                                            Add to cart
                                        </button>
                                        <a aria-label="Add To Wishlist" class="action-btn hover-up"
                                            href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                        <!-- <a aria-label="Compare" class="action-btn hover-up" href="shop-compare.html"><i
                                                class="fi-rs-shuffle"></i></a> -->
                                    </div>
                                    <div class="selec-btns" style="display: flex; gap: 10px; flex-wrap: wrap">
                                        <a class="select-lens" href="prescription.html">Select Lens</a>
                                        <a class="select-lens"
                                            href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20want%20to%20place%20an%20order.%20Please%20assist%20me.">Order
                                            On WhatsApp</a>
                                    </div>
                                </div>
                                <ul class="product-meta font-xs color-grey mt-50">
                                    <li class="mb-5">SKU: <a href="#">FWM15VKT</a></li>
                                    <!-- <li class="mb-5">Tags: <a href="#" rel="tag">Cloth</a>, <a href="#"
                                            rel="tag">Women</a>, <a href="#" rel="tag">Dress</a> </li> -->
                                    <li>
                                        Availability:<span class="in-stock text-success ml-5">8 Items In Stock</span>
                                    </li>
                                </ul>
                            </div>
                            <!-- Detail Info -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- navbar start -->
    <header class="header-area header-style-1 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li>
                                    <i class="fi-rs-smartphone"></i>
                                    <a href="#">+92 339 1339339</a>
                                </li>
                                <li>
                                    <i class="fi-rs-marker"></i>
                                    <a href="page-contact.html">
                                        <span data-lang-en="Our location" data-lang-ur="ہمارا پتہ">Our location</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4">
                        <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li>
                                        Get great devices up to 50% off
                                        <a href="shop-fullwidth.html">View details</a>
                                    </li>
                                    <li>Supper Value Deals - Save more with coupons</li>
                                    <li>
                                        Trendy 25silver jewelry, save up 35% off today
                                        <a href="shop-fullwidth.html">Shop now</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Language button -->

                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info header-info-right">
                            <ul>
                                <li>
                                    <a class="language-dropdown-active" href="#" onclick="setLanguage('en')">
                                        <i class="fi-rs-world"></i> English
                                        <i class="fi-rs-angle-small-down"></i>
                                    </a>
                                    <ul class="language-dropdown">
                                        <li>
                                            <a href="#" onclick="setLanguage('ur')" style="font-size: larger">
                                                <img src="frontend/assets/imgs/theme/flag-fr.png"
                                                    alt="PAKISTAN dropdown image" />
                                                اردو
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    @guest
                                        @if (Route::has('login'))
                                            <i class="fi-rs-user"></i><a href="{{ route('login') }}">
                                                <span data-lang-en="Log In" data-lang-ur="لاگ اِن">Log In</span>
                                            </a>
                                        @endif

                                        @if (Route::has('register'))
                                            <i class="fi-rs-user"></i><a href="{{ route('register') }}">
                                                <span data-lang-en="Sign Up" data-lang-ur="سائن اپ">Sign Up</span>
                                            </a>
                                        @endif
                                    @else
                                    <li class="dropdown">
                                        <i class="fi-rs-user"></i><a id="navbarDropdown" href="#" role="button"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                            <span>{{ Auth::user()->name }}</span>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                                onclick="event.preventDefault();
                                                                 document.getElementById('logout-form').submit();">
                                                <span data-lang-en="Logout" data-lang-ur="لاگ آؤٹ">Logout</span>
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        </div>
                                    </li>
                                @endguest
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Language button End -->
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <a href="{{ route('frontend.home') }}"><img src="frontend/assets/imgs/theme/logo.svg"
                                alt="logo" /></a>

                    </div>
                    <div class="header-right">
                        <div class="search-style-2">
                            <form action="#">
                                <select class="select-active">
                                    <option>All Categories</option>
                                    <option>Women's</option>
                                    <option>Men's</option>
                                    <option>Cellphones</option>
                                    <option>Computer</option>
                                    <option>Electronics</option>
                                    <option>Accessories</option>
                                    <option>Home & Garden</option>
                                    <option>Luggage</option>
                                    <option>Shoes</option>
                                    <option>Mother & Kids</option>
                                </select>
                                <input type="text" placeholder="Search for items..." />
                            </form>
                        </div>
                        <div class="header-action-right">
                            <div class="header-action-2">
                                <div class="header-action-icon-2">
                                    <a href="shop-wishlist.html">
                                        <img class="svgInject" alt="Evara"
                                            src="frontend/assets/imgs/theme/icons/icon-heart.svg" />
                                        <span class="pro-count blue">4</span>
                                    </a>
                                </div>
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="shop-cart.html">
                                        <img alt="Evara" src="frontend/assets/imgs/theme/icons/icon-cart.svg" />
                                        <span class="pro-count blue">2</span>
                                    </a>
                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <ul>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="shop-product-full.html"><img alt="Evara"
                                                            src="frontend/assets/imgs/shop/thumbnail-3.jpg" /></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4>
                                                        <a href="shop-product-full.html">Daisy Casual Bag</a>
                                                    </h4>
                                                    <h4><span>1 × </span>$800.00</h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="#"><i class="fi-rs-cross-small"></i></a>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="shop-product-full.html"><img alt="Evara"
                                                            src="frontend/assets/imgs/shop/thumbnail-2.jpg" /></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4>
                                                        <a href="shop-product-full.html">Corduroy Shirts</a>
                                                    </h4>
                                                    <h4><span>1 × </span>$3200.00</h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="#"><i class="fi-rs-cross-small"></i></a>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="shopping-cart-footer">
                                            <div class="shopping-cart-total">
                                                <h4>Total <span>$4000.00</span></h4>
                                            </div>
                                            <div class="shopping-cart-button">
                                                <a href="shop-cart.html" class="outline">View cart</a>
                                                <a href="shop-checkout.html">Checkout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="index.html"><img src="frontend/assets/imgs/theme/logo.svg" alt="logo" /></a>
                    </div>
                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="active" href="{{ route('frontend.perchaseGuide') }}">
                                <span class="fi-rs-apps"></span>
                                <span data-lang-en="Purchase Guide" data-lang-ur="خریداری کی رہنمائی">Purchase
                                    Guide</span>
                            </a>
                        </div>
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                    <li>
                                        <a class="active" href="{{ route('frontend.home') }}">
                                            <span data-lang-en="Home" data-lang-ur="ہوم">Home</span>
                                        </a>
                                    </li>

                                    <!-- eyeglasses start -->
                                    <li class="position-static">
                                        <a href="shop-fullwidth.html">
                                            <span data-lang-en="Eyeglasses"
                                                data-lang-ur="نظر کے چشمے">Eyeglasses</span>
                                            <i class="fi-rs-angle-down"></i>
                                        </a>

                                        <ul class="mega-menu">
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-product-full.html">Men</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-product-full.html">Club Master</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rayban - Wafarer</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Aviator</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Round Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Square Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Transparent</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-product-full.html">Women</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-product-full.html">Transparent</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Square Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Round Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Aviator</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rayban - Wafarer</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rayban - Club Master</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="#">Kids</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-product-full.html">Gaming glasses</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Screen Protection</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Transparent</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Round Shape</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <!-- eyeglasses start end -->
                                    <li class="position-static">
                                        <a href="shop-fullwidth.html">
                                            <span data-lang-en="Sunglasses" data-lang-ur="سن گلاسز">Sunglasses</span>
                                            <i class="fi-rs-angle-down"></i>
                                        </a>

                                        <ul class="mega-menu">
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-product-full.html">Women's
                                                    Sunglasses</a>
                                                <ul>
                                                    <li><a href="shop-product-full.html"></a></li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rayban A+</a>
                                                    </li>
                                                    <li><a href="shop-product-full.html">LV A+</a></li>
                                                    <li>
                                                        <a href="shop-product-full.html">Round Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Square shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rectangle</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-product-full.html">Men's
                                                    Sunglasses</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-product-full.html">Rayban A+</a>
                                                    </li>
                                                    <li><a href="shop-product-full.html">LV A+</a></li>
                                                    <li>
                                                        <a href="shop-product-full.html">Square shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Round Shape</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-product-full.html">Rectangle</a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="position-static">
                                        <a href="shop-fullwidth.html">
                                            <span data-lang-en="Screen Glasses"
                                                data-lang-ur="اسکرین لائٹ سے حفاظت کے چشمے">Screen Glasses</span>
                                        </a>
                                    </li>
                                    <li class="position-static">
                                        <a href="#">
                                            <span data-lang-en="Lenses" data-lang-ur="کانٹیکٹ لینسز">
                                                Lenses</span>
                                            <i class="fi-rs-angle-down"></i>
                                        </a>

                                        <ul class="mega-menu">
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-fullwidth.html">Transparent
                                                    Lenses</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Daily Disposable</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Monthly Disposable</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Toric Lenses (Monthly
                                                            Disposable)</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Yearly Disposable</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="shop-fullwidth.html">Colored Lenses</a>
                                                <ul>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Daily Disposable</a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-fullwidth.html">Monthly Disposable</a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="shop-product-full.html"><img
                                                            src="frontend/assets/imgs/banner/menu-banner.jpg"
                                                            alt="Evara" /></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>
                                                            Don't miss<br />
                                                            Trending
                                                        </h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-success">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="shop-product-full.html">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span>
                                                            off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>

                                    <li>
                                        <a href="page-about.html">
                                            <span data-lang-en="About" data-lang-ur="ہمارے بارے میں">About</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p>
                            <i class="fi-rs-headset"></i><span>Hotline</span>042 35197464
                        </p>
                    </div>
                    <p class="mobile-promotion">
                        Happy <span class="text-brand">Mother's Day</span>. Big Sale Up to
                        40%
                    </p>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="shop-wishlist.html">
                                    <img alt="Evara" src="frontend/assets/imgs/theme/icons/icon-heart.svg" />
                                    <span class="pro-count white">4</span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="shop-cart.html">
                                    <img alt="Evara" src="frontend/assets/imgs/theme/icons/icon-cart.svg" />
                                    <span class="pro-count white">2</span>
                                </a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="shop-product-full.html"><img alt="Evara"
                                                        src="frontend/assets/imgs/shop/thumbnail-3.jpg" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4>
                                                    <a href="shop-product-full.html">Plain Striola Shirts</a>
                                                </h4>
                                                <h3><span>1 × </span>$800.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="shop-product-full.html"><img alt="Evara"
                                                        src="frontend/assets/imgs/shop/thumbnail-4.jpg" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4>
                                                    <a href="shop-product-full.html">Macbook Pro 2022</a>
                                                </h4>
                                                <h3><span>1 × </span>$3500.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>$383.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="shop-cart.html">View cart</a>
                                            <a href="shop-checkout.html">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href="index.html"><img src="frontend/assets/imgs/theme/logo.svg" alt="logo" /></a>
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-search search-style-3 mobile-header-border">
                    <form action="#">
                        <input type="text" placeholder="Search for items…" />
                        <button type="submit"><i class="fi-rs-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <div class="main-categori-wrap mobile-header-border">
                        <!-- <a class="categori-button-active-2" href="#">
                        <span class="fi-rs-apps"></span>Purchse Guide
                    </a> -->
                        <a class="active" href="page-purchase-guide.html"><span class="fi-rs-apps"></span>Purchase
                            Guide</a>

                        <!-- <div class="categori-dropdown-wrap categori-dropdown-active-small">
                        <ul>
                            <li><a href="shop-grid-right.html"><i class="evara-font-dress"></i>Women's Eyeglasses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-tshirt"></i>Men's Eyeglasses</a></li>
                            <li> <a href="shop-grid-right.html"><i class="evara-font-smartphone"></i> Kids Eyeglasses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-desktop"></i>Men's Sunglasses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-cpu"></i>Women's Sunglasses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-home"></i>Contact Lenses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-high-heels"></i>Color Lenses</a></li>
                            <li><a href="shop-grid-right.html"><i class="evara-font-teddy-bear"></i>Transparent Lenses</a></li>
                        </ul>
                    </div> -->
                    </div>
                    <!-- mobile menu start -->
                    <nav>
                        <ul class="mobile-menu">
                            <li class="menu-item-has-children">
                                <span class="menu-expand"></span><a href="index.html">Home</a>
                            </li>

                            <!-- eyeglasses section strat-->
                            <li class="menu-item-has-children">
                                <span class="menu-expand"></span><a href="#">Eyeglasses</a>
                                <ul class="dropdown">
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Women</a>
                                        <ul class="dropdown">
                                            <li><a href="shop-product-full.html">Dresses</a></li>
                                            <li>
                                                <a href="shop-product-full.html">Blouses & Shirts</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Hoodies & Sweatshirts</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Women's Sets</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Men</a>
                                        <ul class="dropdown">
                                            <li><a href="shop-product-full.html">Jackets</a></li>
                                            <li>
                                                <a href="shop-product-full.html">Casual Faux Leather</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Genuine Leather</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">kids</a>
                                        <ul class="dropdown">
                                            <li>
                                                <a href="shop-product-full.html">Gaming Laptops</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Ultraslim Laptops</a>
                                            </li>
                                            <li><a href="shop-product-full.html">Tablets</a></li>
                                            <li>
                                                <a href="shop-product-full.html">Laptop Accessories</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Tablet Accessories</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <!-- eyeglasses section end-->
                            <!-- screenglasses section strat-->
                            <li class="menu-item-has-children">
                                <span class="menu-expand"></span><a href="#">Screen Glasses</a>
                            </li>
                            <!-- screenglasses section end-->
                            <!-- sunglasses section strat-->
                            <li class="menu-item-has-children">
                                <span class="menu-expand"></span><a href="#">Sunglasses</a>
                                <ul class="dropdown">
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Men</a>
                                        <ul class="dropdown">
                                            <li><a href="shop-product-full.html">Dresses</a></li>
                                            <li>
                                                <a href="shop-product-full.html">Blouses & Shirts</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Hoodies & Sweatshirts</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Women's Sets</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Women</a>
                                        <ul class="dropdown">
                                            <li><a href="shop-product-full.html">Jackets</a></li>
                                            <li>
                                                <a href="shop-product-full.html">Casual Faux Leather</a>
                                            </li>
                                            <li>
                                                <a href="shop-product-full.html">Genuine Leather</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <!-- sunglasses section end-->
                            <!-- lens collection section strat-->
                            <li class="menu-item-has-children">
                                <span class="menu-expand"></span><a href="#"> Lenses</a>
                                <ul class="dropdown">
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Transparent Lenses</a>
                                        <ul class="dropdown">
                                            <li>
                                                <a href="shop-fullwidth.html">Daily Disposable</a>
                                            </li>
                                            <li>
                                                <a href="shop-fullwidth.html">Monthly Disposable</a>
                                            </li>
                                            <li>
                                                <a href="shop-fullwidth.html">Toric Lenses (Monthly Disposable)</a>
                                            </li>
                                            <li>
                                                <a href="shop-fullwidth.html">Yearly Disposable</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <span class="menu-expand"></span><a href="#">Color Lenses</a>
                                        <ul class="dropdown">
                                            <li>
                                                <a href="shop-fullwidth.html">Daily Disposable</a>
                                            </li>
                                            <li>
                                                <a href="shop-fullwidth.html">Monthly Disposable</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <!-- lens collection section end-->
                        </ul>
                    </nav>
                    <!-- mobile menu end -->
                </div>
                <div class="mobile-header-info-wrap mobile-header-border">
                    <div class="single-mobile-header-info mt-30">
                        <a href="page-contact.html"> Our location </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="page-login-register.html">Log In / Sign Up </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="#">+92 339 1339339 </a>
                    </div>
                </div>
                <div class="mobile-social-icon">
                    <h5 class="mb-15 text-grey-4">Follow Us</h5>
                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                            alt="" /></a>
                    <!-- <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg" alt=""></a> -->
                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                            alt="" /></a>
                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                            alt="" /></a>
                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-youtube.svg"
                            alt="" /></a>
                </div>
            </div>
        </div>
    </div>
    <!-- navbar end -->

    @yield('content')

    <footer class="main">
        <section class="newsletter p-30 text-white wow fadeIn animated">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-md-3 mb-lg-0">
                        <div class="row align-items-center">
                            <div class="col flex-horizontal-center">
                                <img class="icon-email" src="frontend/assets/imgs/theme/icons/icon-email.svg"
                                    alt="" />
                                <h4 class="font-size-20 mb-0 ml-3">Update me Shayan</h4>
                            </div>
                            <div class="col my-4 my-md-0 des">
                                <h5 class="font-size-15 ml-4 mb-0">
                                    shyan please make this functional<strong>
                                        but please dont remove this section</strong>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- Subscribe Form -->
                        <form class="form-subcriber d-flex wow fadeIn animated">
                            <input type="email" class="form-control bg-white font-small"
                                placeholder="Enter your email" />
                            <button class="btn bg-dark text-white" type="submit">
                                Subscribe
                            </button>
                        </form>
                        <!-- End Subscribe Form -->
                    </div>
                </div>
            </div>
        </section>
        <section class="section-padding footer-mid">
            <div class="container pt-15 pb-20">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="widget-about font-md mb-md-5 mb-lg-0">
                            <div class="logo logo-width-1 wow fadeIn animated">
                                <a href="index.html"><img src="frontend/assets/imgs/theme/logo.svg"
                                        alt="logo" /></a>
                            </div>
                            <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">
                                Contact
                            </h5>
                            <p class="wow fadeIn animated">
                                <strong>Address: </strong> Hali Rd, Gulberg 2, Lahore
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>Phone: </strong>+92 339 1339339
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>Hours: </strong>10:00 AM - 10:00 PM, Mon - Sat
                            </p>
                            <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">
                                Follow Us
                            </h5>
                            <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                                <a href="https://www.facebook.com/VisionPlusOpticianPK"><img
                                        src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                        alt="Facebook logo" /></a>
                                <!-- <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg" alt=""></a> -->
                                <a href="https://www.instagram.com/visionplusopticianspk/"><img
                                        src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                        alt="" /></a>
                                <a href="https://www.youtube.com/@VisionPlusOptician"><img
                                        src="frontend/assets/imgs/theme/icons/icon-youtube.svg" alt="" /></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <h5 class="widget-title wow fadeIn animated">About</h5>
                        <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                            <li><a href="page-about.html">About Us</a></li>
                            <li><a href="page-contact.html">Our Location</a></li>
                            <li><a href="page-privacy-policy.html">Privacy Policy</a></li>
                            <li><a href="page-terms.html">Terms &amp; Conditions</a></li>
                            <li><a href="page-contact.html">Contact Us</a></li>
                            <li>
                                <a href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20need%20assistance%20regarding%20my%20order,%20shipping,%20or%20product%20information.%20Please%20help%20me. "
                                    target="_blank">Support Center</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <h5 class="widget-title wow fadeIn animated">My Account</h5>
                        <ul class="footer-list wow fadeIn animated">
                            <li><a href="page-login-register.html">Sign In</a></li>
                            <li><a href="shop-cart.html">View Cart</a></li>
                            <li><a href="shop-wishlist.html">My Wishlist</a></li>
                            <li><a href="page-purchase-guide.html">Help</a></li>
                            <li><a href="page-contact.html">Our Outlets</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="widget-title wow fadeIn animated">How to order!</h5>
                        <div class="row">
                            <div class="col-md-8 col-lg-12">
                                <p class="wow fadeIn animated">
                                    Click on Below Button For Order Guide
                                </p>
                                <!-- <div class="download-app wow fadeIn animated">
                                    <a href="page-purchase-guide.html" class="hover-up mb-sm-4 mb-lg-0"><img
                                            class="active" src="frontend/assets/imgs/theme/PG.jpg" alt=""></a>
                                    <a href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20want%20to%20place%20an%20order.%20Please%20assist%20me."
                                        target="_blank" class="hover-up"><img src="frontend/assets/imgs/theme/WP.jpg" alt=""></a>
                                </div> -->
                                <div class="selec-btns" style="display: flex; gap: 10px; flex-wrap: wrap">
                                    <a class="select-lens" href="page-purchase-guide.html">How to Order</a>
                                    <a class="select-lens" href="blog-category-fullwidth.html">Blog</a>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-12 mt-md-3 mt-lg-0">
                                <p class="mb-20 wow fadeIn animated">
                                    Secured Payment Gateways
                                </p>
                                <img class="wow fadeIn animated" src="frontend/assets/imgs/theme/payment-method.png"
                                    alt="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container pb-20 wow fadeIn animated">
            <div class="row">
                <div class="col-12 mb-20">
                    <div class="footer-bottom"></div>
                </div>
                <div class="col-lg-6">
                    <p class="float-md-left font-sm text-muted mb-0">
                        &copy; 2025,
                        <strong class="text-brand">Vision Plus Optical</strong> — Your
                        Trusted Eye Care Partner.
                    </p>
                </div>

                <div class="col-lg-6">
                    <p class="text-lg-end text-start font-sm text-muted mb-0">
                        Designed by
                        <a href="#"><strong class="text-brand">Ahsan Saeed</strong></a>. All rights reserved
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <h5 class="mb-10">Sharpening your vision… Please wait</h5>
                    <div class="loader">
                        <div class="bar bar1"></div>
                        <div class="bar bar2"></div>
                        <div class="bar bar3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Elegant WhatsApp Floating Button -->
    <a href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20need%20assistance."
        class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
        <!-- WhatsApp Icon SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" class="bi bi-whatsapp"
            viewBox="0 0 16 16">
            <path
                d="M13.601 2.326A7.875 7.875 0 0 0 8.005 0C3.582 0 .007 3.575 0 7.994a7.942 7.942 0 0 0 1.104 4.04L.058 16l4.124-1.08a7.973 7.973 0 0 0 3.823.974h.004c4.422 0 8.005-3.575 8.005-7.994a7.93 7.93 0 0 0-2.413-5.574ZM8.005 14.6a6.56 6.56 0 0 1-3.356-.923l-.24-.143-2.447.64.654-2.386-.156-.246a6.556 6.556 0 0 1 5.547-9.842h.003a6.559 6.559 0 0 1 6.548 6.548c0 3.623-2.956 6.552-6.553 6.552Zm3.666-4.967c-.2-.1-1.18-.582-1.364-.648-.183-.065-.317-.1-.45.1-.134.2-.516.648-.633.782-.116.134-.233.15-.433.05-.2-.1-.843-.31-1.604-.991-.593-.528-.993-1.177-1.11-1.376-.117-.2-.012-.3.088-.4.09-.09.2-.233.3-.35.1-.117.134-.2.2-.333.067-.134.034-.25-.017-.35-.05-.1-.45-1.084-.616-1.484-.162-.39-.327-.334-.45-.34l-.383-.006a.737.737 0 0 0-.533.25c-.183.2-.7.683-.7 1.667 0 .983.717 1.935.817 2.067.1.133 1.41 2.15 3.42 3.015.478.206.85.33 1.14.422.48.153.917.132 1.263.08.385-.057 1.18-.48 1.347-.944.167-.465.167-.865.117-.95-.05-.084-.183-.133-.383-.233Z" />
        </svg>
    </a>
    <!-- End Elegant WhatsApp Floating Button -->
    <!--Live sales notification  start-->
    <div id="sales-notification" class="sales-popup">
        <span id="sales-text">🛍️ A customer just made a purchase!</span>
    </div>
    <!--Live sales notification  End-->


    <!-- Vendor JS-->
 <!-- Vendor JS -->
<script src="{{ asset('frontend/assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/slick.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery.syotimer.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/wow.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery-ui.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/magnific-popup.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/select2.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/waypoints.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/counterup.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/images-loaded.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/isotope.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/scrollup.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery.vticker-min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery.theia.sticky.js') }}"></script>
<script src="{{ asset('frontend/assets/js/plugins/jquery.elevatezoom.js') }}"></script>

<!-- Template JS -->
<script src="{{ asset('frontend/assets/js/main.js') }}?v=3.4"></script>
<script src="{{ asset('frontend/assets/js/shop.js') }}?v=3.4"></script>


    <!-- Start language button  -->
    <script>
        function setLanguage(lang) {
            const elements = document.querySelectorAll("[data-lang-en]");
            elements.forEach((el) => {
                el.textContent = el.getAttribute(`data-lang-${lang}`);
            });

            localStorage.setItem("preferredLang", lang);
        }

        // Auto apply language on page load
        window.onload = () => {
            const savedLang = localStorage.getItem("preferredLang") || "en";
            setLanguage(savedLang);
        };
    </script>

    <!-- End language button  -->

    <!-- Animated curser -->
    <script>
        const cursor = document.createElement("div");
        cursor.classList.add("custom-cursor");
        document.body.appendChild(cursor);

        const numDots = 8; // Number of legs
        const radius = 20; // Orbit radius
        const dots = [];

        for (let i = 0; i < numDots; i++) {
            const dot = document.createElement("div");
            dot.classList.add("cursor-dot");
            cursor.appendChild(dot);
            dots.push(dot);
        }

        let mouseX = 0,
            mouseY = 0;

        document.addEventListener("mousemove", (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursor.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
        });

        function animateDots() {
            const time = performance.now() / 500;
            dots.forEach((dot, index) => {
                const angle = ((Math.PI * 2) / numDots) * index + time;
                const x = Math.cos(angle) * radius;
                const y = Math.sin(angle) * radius;
                dot.style.transform = `translate(${x}px, ${y}px)`;
            });
            requestAnimationFrame(animateDots);
        }

        animateDots();
    </script>

    <script>
        particlesJS("particles-js", {
            particles: {
                number: {
                    value: 100,
                    density: {
                        enable: true,
                        value_area: 800,
                    },
                },
                color: {
                    value: "#D0F3EC",
                },
                shape: {
                    type: "circle",
                },
                opacity: {
                    value: 0.8,
                    random: false,
                },
                size: {
                    value: 3,
                    random: true,
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#D0F3EC",
                    opacity: 0.5,
                    width: 1,
                },
                move: {
                    enable: true,
                    speed: 3,
                    direction: "none",
                    random: false,
                    straight: false,
                    out_mode: "out",
                    attract: {
                        enable: true,
                        rotateX: 600,
                        rotateY: 1200,
                    },
                },
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: true,
                        mode: "grab",
                    },
                    onclick: {
                        enable: false,
                    },
                    resize: true,
                },
                modes: {
                    grab: {
                        distance: 200,
                        line_linked: {
                            opacity: 0.6,
                        },
                    },
                },
            },
            retina_detect: true,
        });
    </script>
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = "https://embed.tawk.to/680094e91d1b06190d6f921f/1ip14bchr";
            s1.charset = "UTF-8";
            s1.setAttribute("crossorigin", "*");
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    <!--Live sales notification  start-->
    <script>
        const messages = [
            "👓 Abdullah from Lahore purchased Eyeglasses – 5 min ago",
            "🛍 Sara from Karachi just bought Screen Glasses  – few minutes ago!",
            "👓 Ali from Lahore purchased Eyeglasses  – few minutes ago!",
            "📦 Aysha from Islamabad ordered Contact Lenses 🔥 Just now!",
            "🛒 Hamza from Multan just placed an order 🔥 Just now!",
            "💼 Ahsan from Faisalabad bought Sunglasses ",
            "👓 Saqib Ali from Lahore purchased Club Master 🔥Stylish pick!",
        ];

        function showSalePopup() {
            const popup = document.getElementById("sales-notification");
            const text = document.getElementById("sales-text");

            const randomMsg = messages[Math.floor(Math.random() * messages.length)];
            text.textContent = randomMsg;

            popup.style.display = "block";

            setTimeout(() => {
                popup.style.display = "none";
            }, 5000);
        }

        // Show popup every 15–25 seconds randomly
        setInterval(showSalePopup, Math.floor(Math.random() * 10000) + 5000);
    </script>
    <!--Live sales notification  End-->
</body>

</html>
