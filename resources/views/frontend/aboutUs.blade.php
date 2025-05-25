@extends('frontend.layouts.app')

@section('content')
    <main class="main single-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontend.home') }}" rel="nofollow">Home</a>
                    <span></span> Pages
                    <span></span> About us
                </div>
            </div>
        </div>
        <section class="section-padding">
            <div class="container pt-25">
                <div class="row">
                    <div class="col-lg-6 align-self-center mb-lg-0 mb-4">
                        <h6 class="mt-0 mb-15 text-uppercase font-sm text-brand wow fadeIn animated">Vision Plus
                            Opticians</h6>
                        <h2 class="font-heading mb-40">
                            Trusted by 60,000+ Customers Across Pakistan — Now Serving Smiles Worldwide 🌍
                        </h2>
                        <p>
                            <strong>Founded in 1998, Vision Plus Opticians has been a trusted name in eye care for over
                                25 years.</strong>
                            With a legacy built on trust, quality, and customer satisfaction, we’ve proudly served more
                            than
                            <strong>60,000 customers</strong> across Pakistan. Our commitment goes beyond just providing
                            glasses — we deliver
                            comfort, confidence, and care through every pair. Now, as we extend our services worldwide,
                            our mission
                            remains the same: to offer affordable, stylish, and reliable eyewear for all, backed by
                            decades of expertise
                            and passion.
                        </p>

                    </div>
                    <div class="col-lg-6">
                        <img src="frontend/assets/imgs/page/about-1.png" alt="Shop image" height="400px"
                            class="border-radius-10 hover-up">
                    </div>
                </div>
            </div>
        </section>
        <section id="team" class="pt-25 wow fadeIn animated">
            <div class="container">
                <div class="row mb-50 align-items-center">
                    <div class="col-md-6">
                        <h6 class="mt-0 mb-15 text-uppercase font-sm text-brand wow fadeIn animated">Our Team</h6>
                        <h2 class="mb-15 wow fadeIn animated">
                            <p><strong>Meet the leadership team behind VisionPlus Opticians</strong></p>

                        </h2>
                    </div>
                    <!-- <div class="col-md-6 text-md-end mt-30">
                            <a
                                class="btn btn-outline btn-lg btn-brand-outline font-weight-bold text-brand text-hover-white border-radius-5 btn-shadow-brand hover-up">All
                                Members</a>
                        </div> -->
                </div>
                <div class="position-relative">
                    <div class="row wow fadeIn animated justify-content-center">
                        <div class="col-lg-3 col-md-6">
                            <div class="blog-card border-radius-10 overflow-hidden text-center">
                                <img src="frontend/assets/imgs/page/avatar-11.jpg" alt=""
                                    class="border-radius-10 mb-30 hover-up">
                                <h4 class="fw-500 mb-0">Maqbool Ahmad Khan</h4>
                                <p class="fw-400 text-brand mb-10">Chief Executive Officer (CEO) & Founder</p>
                                <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0 animated">
                                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                            alt=""></a>
                                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                            alt=""></a>
                                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                            alt=""></a>
                                    <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                            alt=""></a>
                                </div>
                            </div>
                        </div>
                        <div class="row wow fadeIn animated">
                            <div class="col-lg-3 col-md-6">
                                <div class="blog-card border-radius-10 overflow-hidden text-center">
                                    <img src="frontend/assets/imgs/page/avatar-1.jpg" alt=""
                                        class="border-radius-10 mb-30 hover-up">
                                    <h4 class="fw-500 mb-0">Abdullah Maqbool Khan</h4>
                                    <p class="fw-400 text-brand mb-10">Executive Vice President (EVP)</p>
                                    <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0 animated">
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                                alt=""></a>
                                    </div>
                                </div>
                            </div>
                            <!--col-->
                            <div class="col-lg-3 col-md-6">
                                <div class="blog-card border-radius-10 overflow-hidden text-center">
                                    <img src="frontend/assets/imgs/page/avatar-2.jpg" alt=""
                                        class="border-radius-10 mb-30 hover-up">
                                    <h4 class="fw-500 mb-0">Muhammad Saqib</h4>
                                    <p class="fw-400 text-brand mb-10">Finance & Operations Manager</p>
                                    <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0 animated">
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                                alt=""></a>
                                    </div>
                                </div>
                            </div>
                            <!--col-->
                            <div class="col-lg-3 col-md-6">
                                <div class="blog-card border-radius-10 overflow-hidden text-center">
                                    <img src="frontend/assets/imgs/page/avatar-3.jpg" alt=""
                                        class="border-radius-10 mb-30 hover-up">
                                    <h4 class="fw-500 mb-0">Muhammad Afzal</h4>
                                    <p class="fw-400 text-brand mb-10"> Senior Branch Manager,Gulberg</p>
                                    <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0 animated">
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                                alt=""></a>
                                    </div>
                                </div>
                            </div>
                            <!--col-->
                            <div class="col-lg-3 col-md-6">
                                <div class="blog-card border-radius-10 overflow-hidden text-center">
                                    <img src="frontend/assets/imgs/page/avatar-4.jpg" alt=""
                                        class="border-radius-10 mb-30 hover-up">
                                    <h4 class="fw-500 mb-0">Muhammad Ajmal Khan</h4>
                                    <p class="fw-400 text-brand mb-10">Branch Operations Manager,Township</p>
                                    <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0 animated">
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-facebook.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-twitter.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-instagram.svg"
                                                alt=""></a>
                                        <a href="#"><img src="frontend/assets/imgs/theme/icons/icon-pinterest.svg"
                                                alt=""></a>
                                    </div>
                                </div>
                            </div>
                            <!--col-->
                        </div>
                    </div>
                </div>
        </section>
        <section id="work" class="mt-40 pt-50 pb-50 section-border">
            <div class="container">
                <div class="row mb-50">
                    <div class="col-lg-12 col-md-12 text-center">
                        <h6 class="mt-0 mb-5 text-uppercase  text-brand font-sm wow fadeIn animated">Vision Plus
                            Opticians
                        </h6>
                        <h2 class="mb-15 text-grey-1 wow fadeIn animated">Our Main Branches</h2>
                        <p class="w-50 m-auto text-grey-3 wow fadeIn animated">We proudly operates three
                            state-of-the-art branches across Lahore, making expert eye care and premium eyewear easily
                            accessible.
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 text-center mb-md-0 mb-4">
                        <img class="btn-shadow-brand hover-up border-radius-10 bg-brand-muted wow fadeIn animated"
                            src="frontend/assets/imgs/page/company-1.jpg" alt="">
                        <h4 class="mt-30 mb-15 wow fadeIn animated">Gulberg Lahore</h4>
                        <p class="text-grey-3 wow fadeIn animated">27 Division St, New York<br>NY 10002, USA</p>
                    </div>
                    <div class="col-md-4 text-center mb-md-0 mb-4">
                        <img class="btn-shadow-brand hover-up border-radius-10 bg-brand-muted wow fadeIn animated"
                            src="frontend/assets/imgs/page/company-2.jpg" alt="">
                        <h4 class="mt-30 mb-15 wow fadeIn animated">Allama Iqbal Town</h4>
                        <p class="text-grey-3 wow fadeIn animated">22 Rue des Carmes<br> 75005 Paris</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <img class="btn-shadow-brand hover-up border-radius-10 bg-brand-muted wow fadeIn animated"
                            src="frontend/assets/imgs/page/company-3.jpg" alt="">
                        <h4 class="mt-30 mb-15 wow fadeIn animated">Township Lahore</h4>
                        <p class="text-grey-3 wow fadeIn animated">2476 Raya Yogyakarta,<br>89090 Indonesia</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="testimonials" class="section-padding">
            <div class="container pt-25">
                <div class="row mb-50">
                    <div class="col-lg-12 col-md-12 text-center">
                        <h6 class="mt-0 mb-10 text-uppercase  text-brand font-sm wow fadeIn animated">Customer
                            Experiences</h6>
                        <h2 class="mb-15 text-grey-1 wow fadeIn animated">Clients Love About<br> VisionPlusOptician
                        </h2>
                        <p class="w-50 m-auto text-grey-3 wow fadeIn animated">We believe our
                            customers are our greatest advocates. we're proud to deliver not just eyewear — but confidence,
                            comfort, and care.
                        </p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-1.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Amina Khalid
                                </h5>
                                <p class="font-sm text-grey-5">Khalid & Co.</p>
                                <p class="text-grey-3">I don’t usually leave reviews, but this service truly deserves it.
                                    Great job!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-2.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Zeeshan Malik
                                </h5>
                                <p class="font-sm text-grey-5">Malik Tech Solutions</p>
                                <p class="text-grey-3">Got my eye test and glasses in one visit. Super quick and
                                    professional. Love the modern frames!Highly recommended</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-3.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Fatima Noor
                                </h5>
                                <p class="font-sm text-grey-5">Noor Boutique</p>
                                <p class="text-grey-3">One of the best optical services I’ve experienced. The staff helped
                                    me pick the perfect pair of glasses!.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-4.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Hassan Raza
                                </h5>
                                <p class="font-sm text-grey-5">Creative Minds Studio</p>
                                <p class="text-grey-3">One of the best customer experiences I've ever had. Everything was
                                    absolutely perfect!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-5.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Mehwish Tariq
                                </h5>
                                <p class="font-sm text-grey-5">Glow Beauty Lab</p>
                                <p class="text-grey-3">I was amazed by the quality of the lenses. My vision is crystal
                                    clear and the frames are so elegant!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-30 hover-up d-flex">
                            <div class="hero-card-icon icon-left-2 hover-up ">
                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted"
                                    src="frontend/assets/imgs/page/review-6.png" alt="">
                            </div>
                            <div class="pl-30">
                                <h5 class="mb-5 fw-500">
                                    Umar Farooq
                                </h5>
                                <p class="font-sm text-grey-5">Apolo Art Gallery</p>
                                <p class="text-grey-3">Excellent service! They guided me perfectly and helped finalize my
                                    prescription glasses without any hassle</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="row mt-30">
                        <div class="col-12 text-center">
                            <p class="wow fadeIn animated">
                                <a class="btn btn-brand text-white btn-shadow-brand hover-up btn-lg">View More</a>
                            </p>
                        </div>
                    </div> -->
            </div>
        </section>
        <section class="section-padding">
            <div class="container pb-25">
                <h3 class="section-title mb-20 wow fadeIn animated text-center"><span>Featured</span> Clients</h3>
                <div class="carausel-6-columns-cover position-relative wow fadeIn animated">
                    <div class="carausel-6-columns text-center" id="carausel-6-columns-3">
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-1.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-2.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-3.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-4.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-5.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-6.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="frontend/assets/imgs/banner/brand-3.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
