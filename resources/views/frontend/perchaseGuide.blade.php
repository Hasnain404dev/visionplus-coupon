@extends('frontend.layouts.app')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontend.home') }}" rel="nofollow">Home</a>
                    <span></span> Pages <span></span> Purchase Guide
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container custom">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30 mb-lg-0 mb-sm-5">
                            <div class="single-header  style-2">
                                <h2>Purchase Guide</h2>
                                <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                    <span class="post-by">By <a href="#">VisionPlus</a></span>
                                    <!-- <span class="post-on has-dot">9 April 2020</span>
                                        <span class="time-reading has-dot">8 mins read</span>
                                        <span class="hit-count  has-dot">29k Views</span> -->
                                </div>
                            </div>
                            <figure class="single-thumbnail">
                                <img src="frontend/assets/imgs/page/img-1.jpg" alt="">
                            </figure>
                            <div class="single-content">
                                <h4>1. Frame Kaise Select Karein? <i class="fas fa-glasses"></i></h4>
                                <p>VisionPlus.pk pe sabse pehle <strong>Frame Selection</strong> ka step hota hai.
                                    Yahaan aapko multiple categories milengi:</p>
                                <ul>
                                    <li><i class="fas fa-male"></i> Men: Stylish aur trendy frames jo aapke look ko
                                        upgrade karenge.</li>
                                    <li><i class="fas fa-female"></i> Women: Fashionable aur classy frames har occasion
                                        ke liye.</li>
                                    <li><i class="fas fa-child"></i> Kids: Comfortable aur durable frames jo bachchon ke
                                        liye best hain.</li>
                                </ul>
                                <h4>Frame Style Option <i class="fas fa-glasses"></i></h4>

                                <ul>
                                    <li><i class="fas fa-glasses"></i> Rectangle Frames: Sharp aur defined look ke liye.
                                    </li>
                                    <li><i class="fas fa-circle"></i> Round Frames: Classic aur vintage style ke liye.
                                    </li>
                                    <li><i class="fas fa-eye"></i> Cat-Eye Frames: Stylish aur bold look ke liye, mostly
                                        women prefer.</li>
                                    <li><i class="fas fa-square"></i> Square Frames: Modern aur confident look ke liye.
                                    </li>
                                </ul>




                                <h4>2.Prescription Main Lens Type Kaise Select Karein? <i class="fas fa-eye"></i></h4>
                                <p>Frame select karne ke baad, aapko <strong>Lens Type</strong> choose karna padega.
                                    Yahaan aapke paas 5 options hain:</p>
                                <ul>
                                    <li><i class="fas fa-search-plus"></i> Single Vision (Distance): Door ka clear
                                        dekhna hai.</li>
                                    <li><i class="fas fa-book-reader"></i> Reading Glasses: Padhne ke liye ya close-up
                                        kaam ke liye clear vision.</li>
                                    <li><i class="fas fa-eye-dropper"></i> Bifocal Lenses: Door ka bhi, paas ka bhi ek
                                        hi lens mein.</li>
                                    <li><i class="fas fa-search"></i> Progressive Lenses: Door, beech, aur paas - ek hi
                                        lens mein.</li>
                                    <li><i class="fas fa-glass-martini-alt"></i> Non-Prescription: Style ya eye
                                        protection ke liye.</li>
                                </ul>

                                <section class="mb-40 mt-40">

                                    <div style="max-width: 600px !important;">
                                        <div class=" pre-1"
                                            style="box-shadow: 0px 4px 10px 10px rgba(149, 240, 240, 0.2); border-radius: 10px;">
                                            <img src="frontend/assets/imgs/banner/pre-banner-1.png" alt=""
                                                style="border-radius: 10px;">
                                        </div>
                                    </div>


                                </section>
                                <h4>3. Prescription Details Kaise Fill Karein? <i class="fas fa-file-prescription"></i>
                                </h4>
                                <p>Aap do tareeke se fill kar sakte hain: Manually ya phir Prescription Image upload
                                    karke.</p>
                                <ul>
                                    <li><i class="fas fa-eye"></i> Right Eye (OD): SPH, CYL, Axis, ADD</li>
                                    <li><i class="fas fa-eye"></i> Left Eye (OS): SPH, CYL, Axis, ADD</li>
                                    <li><i class="fas fa-ruler-vertical"></i> Pupillary Distance (PD): Single PD ya Dual
                                        PD</li>
                                </ul>
                                <div class="mt-4 mb-4" style="max-width: 600px !important;">
                                    <div class=" pre-1"
                                        style="box-shadow: 0px 4px 10px 10px rgba(149, 240, 240, 0.2); border-radius: 10px;">
                                        <img src="frontend/assets/imgs/banner/pre-banner-2.png" alt=""
                                            style="border-radius: 10px;">
                                    </div>
                                </div>

                                <h4>4. Lens Features Kaise Select Karein? <i class="fas fa-cogs"></i></h4>
                                <ul>
                                    <li><i class="fas fa-circle"></i> Clear Lens: Basic clear vision without tint.</li>
                                    <li><i class="fas fa-laptop"></i> Blue Light Filtering: Digital screen se aankhon ko
                                        bachata hai.</li>
                                    <li><i class="fas fa-sun"></i> Transition (Photochromic): Bahar sunlight mein
                                        automatically dark ho jaata hai.</li>
                                    <li><i class="fas fa-tint"></i> Tinted Lens: Stylish look ke liye dark shade.</li>
                                </ul>
                                <div class="mt-4 mb-4" style="max-width: 600px !important;">
                                    <div class=" pre-1"
                                        style="box-shadow: 0px 4px 10px 10px rgba(149, 240, 240, 0.2); border-radius: 10px;">
                                        <img src="frontend/assets/imgs/banner/pre-banner-3.png" alt=""
                                            style="border-radius: 10px;">
                                    </div>
                                </div>
                                <h4>5. Lens Options Kaise Select Karein? <i class="fas fa-cogs"></i></h4>
                                <ul>
                                    <li><i class="fas fa-check-circle"></i> Anti-Reflective Coating: Glare kam karta
                                        hai, night driving mein helpful.</li>
                                    <li><i class="fas fa-shield-alt"></i> Scratch Resistance: Lenses durable bante
                                        hain,
                                        scratches nahi aate.</li>
                                    <li><i class="fas fa-weight-hanging"></i> Super Thin & Light: Zyada power wale
                                        lenses bhi lightweight bante hain.</li>
                                    <li><i class="fas fa-sun"></i> Polarized: Sunlight glare ko reduce karta hai.
                                    </li>
                                </ul>
                                <div class="mt-4 mb-4" style="max-width: 600px !important;">
                                    <div class=" pre-1"
                                        style="box-shadow: 0px 4px 10px 10px rgba(149, 240, 240, 0.2); border-radius: 10px;">
                                        <img src="frontend/assets/imgs/banner/pre-banner-4.png" alt=""
                                            style="border-radius: 10px;">
                                    </div>
                                </div>

                                <h4>6. Review Order <i class="fas fa-check"></i></h4>
                                <p>Sab kuch theek hai? <strong>Proceed to Checkout</strong> pe click karein.</p>

                                <h4>7. Payment & Checkout Process <i class="fas fa-credit-card"></i></h4>
                                <ul>
                                    <li><i class="fas fa-university"></i> Bank Transfer</li>
                                    <li><i class="fas fa-mobile-alt"></i> JazzCash</li>
                                    <li><i class="fas fa-wallet"></i> Easypaisa</li>
                                </ul>
                                <p>Address details bhar ke <strong>Place Order</strong> pe click karein.</p>

                                <h4>8. Free Delivery & Tracking <i class="fas fa-truck"></i></h4>
                                <ul>
                                    <li>2-3 days all over Pakistan</li>
                                    <li>Tracking link diya jaayega.</li>
                                </ul>

                                <h4>🎉 Done! Aapke nayi glasses jaldi aapke paas pahunch jaayenge! <i
                                        class="fas fa-glasses"></i></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-area">
                            <!-- <div class="sidebar-widget widget_search mb-50">
                                    <div class="search-form">
                                        <form action="#">
                                            <input type="text" placeholder="Search…">
                                            <button type="submit"> <i class="fi-rs-search"></i> </button>
                                        </form>
                                    </div>
                                </div> -->
                            <!--Widget categories-->
                            <!-- <div class="sidebar-widget widget_categories mb-40">
                                    <div class="widget-header position-relative mb-20 pb-10">
                                        <h5 class="widget-title">Categories</h5>
                                    </div>
                                    <div class="post-block-list post-module-1 post-module-5">
                                        <ul>
                                            <li class="cat-item cat-item-2"><a href="blog-category-list.html">Beauty</a> (3)</li>
                                            <li class="cat-item cat-item-3"><a href="blog-category-list.html">Book</a> (6)</li>
                                            <li class="cat-item cat-item-4"><a href="blog-category-list.html">Design</a> (4)</li>
                                            <li class="cat-item cat-item-5"><a href="blog-category-list.html">Fashion</a> (3)</li>
                                            <li class="cat-item cat-item-6"><a href="blog-category-list.html">Lifestyle</a> (6)</li>
                                            <li class="cat-item cat-item-7"><a href="blog-category-list.html">Travel</a> (2)</li>
                                        </ul>
                                    </div>
                                </div> -->
                            <!--Widget latest posts style 1-->
                            <!-- <div class="sidebar-widget widget_alitheme_lastpost mb-20">
                                    <div class="widget-header position-relative mb-20 pb-10">
                                        <h5 class="widget-title">Trending Now</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 sm-grid-content mb-30">
                                            <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                <a href="blog-post-fullwidth.html">
                                                    <img src="frontend/assets/imgs/blog/blog-1.jpg" alt="">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                <h4 class="post-title mb-10 text-limit-2-row">The litigants on the screen are not actors </h4>
                                                <div class="entry-meta meta-13 font-xxs color-grey">
                                                    <span class="post-on mr-10">25 April</span>
                                                    <span class="hit-count has-dot ">126k Views</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                            <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                <a href="blog-post-fullwidth.html">
                                                    <img src="frontend/assets/imgs/blog/blog-3.jpg" alt="">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-10 text-limit-2-row">Water Partners With Rag &amp; Bone To Consume</h6>
                                                <div class="entry-meta meta-13 font-xxs color-grey">
                                                    <span class="post-on mr-10">25 April</span>
                                                    <span class="hit-count has-dot ">126k Views</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                            <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                <a href="blog-post-fullwidth.html">
                                                    <img src="frontend/assets/imgs/blog/blog-4.jpg" alt="">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-10 text-limit-2-row">The loss is not all that surprising</h6>
                                                <div class="entry-meta meta-13 font-xxs color-grey">
                                                    <span class="post-on mr-10">25 April</span>
                                                    <span class="hit-count has-dot ">126k Views</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                            <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                <a href="blog-post-fullwidth.html">
                                                    <img src="frontend/assets/imgs/blog/blog-5.jpg" alt="">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-10 text-limit-2-row">We got a right to pick a little fight, Bonanza </h6>
                                                <div class="entry-meta meta-13 font-xxs color-grey">
                                                    <span class="post-on mr-10">25 April</span>
                                                    <span class="hit-count has-dot ">126k Views</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                            <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                <a href="blog-post-fullwidth.html">
                                                    <img src="frontend/assets/imgs/blog/blog-6.jpg" alt="">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-10 text-limit-2-row">My entrance exam was on a book of matches </h6>
                                                <div class="entry-meta meta-13 font-xxs color-grey">
                                                    <span class="post-on mr-10">25 April</span>
                                                    <span class="hit-count has-dot ">126k Views</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            <div class="sidebar-widget widget_alitheme_lastpost mb-20">
                                <div class="widget-header position-relative mb-20 pb-10">
                                    <h5 class="widget-title">Trending Now</h5>
                                </div>
                                <div class="row">
                                    <div class="col-12 sm-grid-content mb-30">
                                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                            <a href="blog-post-fullwidth.html">
                                                <img src="frontend/assets/imgs/blog/kidscreenglasses.jpg" alt="kidscreenglasses">
                                            </a>
                                        </div>
                                        <div class="post-content media-body">
                                            <h4 class="post-title mb-10 text-limit-2-row">Protect Your Child’s Eyes
                                                from
                                                Screens Expert Tips
                                                & Glasses</h4>
                                            <div class="entry-meta meta-13 font-xxs color-grey">
                                                <span class="post-on mr-10">05 April</span>
                                                <!-- <span class="hit-count has-dot ">126k Views</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                            <a href="blog-post-fullwidth.html">
                                                <img src="frontend/assets/imgs/blog/buyglassesonline.jpeg" alt="buyglassesonline">
                                            </a>
                                        </div>
                                        <div class="post-content media-body">
                                            <h6 class="post-title mb-10 text-limit-2-row">How To Buy Glasses Online
                                            </h6>
                                            <div class="entry-meta meta-13 font-xxs color-grey">
                                                <span class="post-on mr-10">05 April</span>
                                                <!-- <span class="hit-count has-dot ">126k Views</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                            <a href="blog-post-fullwidth.html">
                                                <img src="frontend/assets/imgs/blog/conatctlens.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="post-content media-body">
                                            <h6 class="post-title mb-10 text-limit-2-row">Buy Contact Lenses Online
                                                for
                                                Clear &
                                                Vision</h6>
                                            <div class="entry-meta meta-13 font-xxs color-grey">
                                                <span class="post-on mr-10">05 May</span>
                                                <!-- <span class="hit-count has-dot ">126k Views</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                            <a href="blog-post-fullwidth.html">
                                                <img src="frontend/assets/imgs/blog/mensunglasse.png" alt="">
                                            </a>
                                        </div>
                                        <div class="post-content media-body">
                                            <h6 class="post-title mb-10 text-limit-2-row">Find Perfect Sunglasses
                                                for
                                                Men</h6>
                                            <div class="entry-meta meta-13 font-xxs color-grey">
                                                <span class="post-on mr-10">05 May</span>
                                                <!-- <span class="hit-count has-dot ">126k Views</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                            <a href="blog-post-fullwidth.html">
                                                <img src="frontend/assets/imgs/blog/reading.png" alt="">
                                            </a>
                                        </div>
                                        <div class="post-content media-body">
                                            <h6 class="post-title mb-10 text-limit-2-row">Choosing the Right Reading
                                                Glasses</h6>
                                            <div class="entry-meta meta-13 font-xxs color-grey">
                                                <span class="post-on mr-10">05 May</span>
                                                <!-- <span class="hit-count has-dot ">126k Views</span> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--Widget ads-->
                            <div class="banner-img wow fadeIn mb-45 animated d-lg-block d-none animated">
                                <img src="frontend/assets/imgs/banner/menu-banner-7.png" alt="screenglasses">
                                <div class="banner-text">
                                    <span>Eyecare</span>
                                    <h4>Buy Screen<br>Glasses</h4>
                                    <a href="shop-fullwidth.html">Shop Now <i class="fi-rs-arrow-right"></i></a>
                                </div>
                            </div>
                            <!--Widget Tags-->
                            <div class="sidebar-widget widget_tags mb-50">
                                <div class="widget-header position-relative mb-20 pb-10">
                                    <h5 class="widget-title">Popular tags </h5>
                                </div>
                                <div class="tagcloud">
                                    <a class="tag-cloud-link" href="blog-category-grid.html">eyeglasses</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">blue Light Filter</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">Lens</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">contact lens</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">transition</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">sunglasses</a>
                                    <a class="tag-cloud-link" href="blog-category-grid.html">reading</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
