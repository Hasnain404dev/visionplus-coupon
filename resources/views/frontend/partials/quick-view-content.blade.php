@if (isset($product) && $product)
    <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="detail-gallery">
                <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                <!-- MAIN SLIDES -->
                <div class="product-image-slider">
                    <!-- Main product image -->
                    @if ($product->main_image)
                        <figure class="border-radius-10">
                            <img src="{{ asset('uploads/products/' . $product->main_image) }}" alt="{{ $product->name }}"
                                data-index="0" />
                        </figure>
                    @else
                        <figure class="border-radius-10">
                            <img src="{{ asset('frontend/assets/imgs/shop/product-placeholder.jpg') }}"
                                alt="{{ $product->name }}" data-index="0" />
                        </figure>
                    @endif

                    <!-- Color images -->
                    @if (isset($product->colors) && $product->colors->count() > 0)
                        @foreach ($product->colors as $index => $color)
                            @if ($color->image)
                                <figure class="border-radius-10">
                                    <img src="{{ asset('uploads/products/colors/' . $color->image) }}"
                                        alt="{{ $product->name }} - {{ $color->color_name }}"
                                        data-index="{{ $index + 1 }}" data-color="{{ $color->color_name }}" />
                                </figure>
                            @endif
                        @endforeach
                    @endif
                </div>

                <!-- THUMBNAILS -->
                <div class="slider-nav-thumbnails pl-15 pr-15">
                    <!-- Main image thumbnail -->
                    @if ($product->main_image)
                        <div>
                            <img src="{{ asset('uploads/products/' . $product->main_image) }}"
                                alt="{{ $product->name }}" data-index="0" />
                        </div>
                    @else
                        <div>
                            <img src="{{ asset('frontend/assets/imgs/shop/product-placeholder.jpg') }}"
                                alt="{{ $product->name }}" data-index="0" />
                        </div>
                    @endif

                    <!-- Color image thumbnails -->
                    @if (isset($product->colors) && $product->colors->count() > 0)
                        @foreach ($product->colors as $index => $color)
                            @if ($color->image)
                                <div>
                                    <img src="{{ asset('uploads/products/colors/' . $color->image) }}"
                                        alt="{{ $product->name }} - {{ $color->color_name }}"
                                        data-index="{{ $index + 1 }}" data-color="{{ $color->color_name }}" />
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
            <!-- End Gallery -->
            <div class="social-icons single-share">
                <ul class="text-grey-5 d-inline-block">
                    <li><strong class="mr-10">Share this:</strong></li>
                    <li class="social-facebook">
                        <a href="#"><img src="{{ asset('frontend/assets/imgs/theme/icons/icon-facebook.svg') }}"
                                alt="" /></a>
                    </li>
                    <li class="social-twitter">
                        <a href="#"><img src="{{ asset('frontend/assets/imgs/theme/icons/icon-twitter.svg') }}"
                                alt="" /></a>
                    </li>
                    <li class="social-instagram">
                        <a href="#"><img src="{{ asset('frontend/assets/imgs/theme/icons/icon-instagram.svg') }}"
                                alt="" /></a>
                    </li>
                    <li class="social-linkedin">
                        <a href="#"><img src="{{ asset('frontend/assets/imgs/theme/icons/icon-pinterest.svg') }}"
                                alt="" /></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="detail-info">
                <h3 class="title-detail mt-30">{{ $product->name }}</h3>
                <div class="clearfix product-price-cover">
                    <div class="product-price primary-color float-left">
                        <ins><span class="text-brand">Rs {{ $product->price }}</span></ins>
                        @if (isset($product->discountprice) && $product->discountprice)
                            <ins><span class="old-price font-md ml-15">Rs {{ $product->discountprice }}</span></ins>
                            <span class="save-price font-md color3 ml-15">{{ $product->discount }}% Off</span>
                        @endif
                    </div>
                </div>
                <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                <div class="short-desc mb-30">
                    <p class="font-sm">{{ $product->description ?? 'No description available' }}</p>
                </div>

                {{-- @if (isset($product->colors) && $product->colors->count() > 0)
                    <div class="attr-detail attr-color mb-15">
                        <strong class="mr-10">Color</strong>
                        <div class="color-buttons mt-2">
                            @foreach ($product->colors as $color)
                                @if ($color->image && !empty($color->color_name) && strtolower($color->color_name) !== 'custom')
                                    <li>
                                        <button type="button" class="color-button"
                                            data-image="{{ asset('uploads/products/colors/' . $color->image) }}"
                                            style="background-color: {{ strtolower($color->color_name) }};">
                                            {{ ucfirst($color->color_name) }}
                                        </button>
                                    </li>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif --}}

                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                <div class="detail-extralink">

                    <div class="product-extra-link2">
                        <button type="button" class="button button-add-to-cart add-to-cart-btn"
                            data-product-id="{{ $product->id }}">Add to cart</button>
                        <a aria-label="Add To Wishlist" class="action-btn hover-up" href="javascript:void(0);"
                            onclick="event.preventDefault(); document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                            <i class="fi-rs-heart"></i>
                        </a>
                        <form id="add-to-wishlist-{{ $product->id }}"
                            action="{{ route('frontend.addToWishList', $product) }}" method="POST"
                            style="display: none;">
                            @csrf
                        </form>
                    </div>
                    <div class="selec-btns mt-2" style="display: flex; gap: 10px; flex-wrap: wrap">
                        {{-- @if ($product->categories->contains('name', 'Eye Glasses')) --}}
                        @if ($product->categories->where('parent.name', 'Eye Glasses')->isNotEmpty())
                            <a class="select-lens" href="{{ route('prescription.show', $product->id) }}">Select
                                Lens</a>
                        @endif
                        {{-- @if ($product->categories->contains('name', 'Lenses')) --}}
                        @if ($product->categories->where('parent.name', 'Lenses')->isNotEmpty())
                            <a class="select-lens" href="{{ route('prescription.show', $product->id) }}">Add
                                Prescription</a>
                        @endif
                        <a class="select-lens"
                            href="https://wa.me/923391339339?text=Hi%20Vision%20Plus%20Optical,%20I%20want%20to%20place%20an%20order.%20Please%20assist%20me.">
                            Order On WhatsApp
                        </a>
                    </div>
                </div>
                <ul class="product-meta font-xs color-grey mt-50">
                    <li class="mb-5">SKU: <a href="#">FWM{{ $product->id }}</a></li>
                    <li>
                        Availability:<span class="in-stock text-success ml-5">{{ $product->stock ?? 8 }} Items In
                            Stock</span>
                    </li>
                </ul>
            </div>
            <!-- Detail Info -->
        </div>
    </div>
@else
    <div class="alert alert-danger">
        Product information not available.
    </div>
@endif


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
