@extends('frontend.layouts.app')

@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontend.home') }}" rel="nofollow">Home</a>
                    <span></span> Shop
                    <span></span> Checkout
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-sm-15">
                        <div class="toggle_info">
                            <span><i class="fi-rs-user mr-10"></i><span class="text-muted">Already have an account?</span>
                                <a href="#loginform" data-bs-toggle="collapse" class="collapsed" aria-expanded="false">Click
                                    here to login</a></span>
                        </div>
                        <div class="panel-collapse collapse login_form" id="loginform">
                            <div class="panel-body">
                                <p class="mb-30 font-sm">If you have shopped with us before, please enter your details
                                    below. If you are a new customer, please proceed to the Billing &amp; Shipping section.
                                </p>
                                <form method="post">
                                    <div class="form-group">
                                        <input type="text" name="email" placeholder="Username Or Email">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" placeholder="Password">
                                    </div>
                                    <div class="login_footer form-group">
                                        <div class="chek-form">
                                            <div class="custome-checkbox">
                                                <input class="form-check-input" type="checkbox" name="checkbox"
                                                    id="remember" value="">
                                                <label class="form-check-label" for="remember"><span>Remember
                                                        me</span></label>
                                            </div>
                                        </div>
                                        <a href="#">Forgot password?</a>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-md" name="login">Log in</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="toggle_info">
                            <span><i class="fi-rs-label mr-10"></i><span class="text-muted">Have a coupon?</span> <a
                                    href="#coupon" data-bs-toggle="collapse" class="collapsed" aria-expanded="false">Click
                                    here to enter your code</a></span>
                        </div>
                        <div class="panel-collapse collapse coupon_form " id="coupon">
                            <div class="panel-body">
                                <p class="mb-30 font-sm">If you have a coupon code, please apply it below.</p>
                                <form method="post">
                                    <div class="form-group">
                                        <input type="text" placeholder="Enter Coupon Code...">
                                    </div>
                                    <div class="form-group">
                                        <button class="btn  btn-md" name="login">Apply Coupon</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="divider mt-50 mb-50"></div>
                    </div>
                </div>
                <form method="post" action="{{ route('frontend.placeOrder') }}">
                    @csrf
                    <div class="row">

                        <div class="col-md-6">
                            <div class="mb-25">
                                <h4>Billing Details</h4>
                            </div>

                            <div class="form-group">
                                <input type="text" required="" name="fname" placeholder="First name *">
                            </div>
                            <div class="form-group">
                                <input type="text" required="" name="lname" placeholder="Last name *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="cname" placeholder="Company Name">
                            </div>
                            <div class="form-group">
                                <input type="text" name="billing_address" required="" placeholder="Address *">
                            </div>
                            <div class="form-group">
                                <input type="text" name="billing_address2" required="" placeholder="Address line2">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="city" placeholder="City / Town *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="state" placeholder="State / County *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="zipcode" placeholder="Postcode / ZIP *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="phone" placeholder="Phone *">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="email" placeholder="Email address *">
                            </div>
                            <div class="ship_detail">
                                <div class="form-group">
                                    <div class="chek-form">
                                        <div class="custome-checkbox">
                                            <input class="form-check-input" type="checkbox" name="checkbox"
                                                id="differentaddress" value="on">
                                            <label class="form-check-label label_info" data-bs-toggle="collapse"
                                                data-target="#collapseAddress" href="#collapseAddress"
                                                aria-controls="collapseAddress" for="differentaddress"><span>Ship to a
                                                    different address?</span></label>
                                        </div>
                                    </div>
                                    <div id="collapseAddress" class="different_address collapse in">
                                        <div class="form-group">
                                            <input type="text" name="shipping_address" required="" placeholder="Address *">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="shipping_address2" required=""
                                                placeholder="Address line2">
                                        </div>
                                        <div class="form-group">
                                            <input required="" type="text" name="shipping_city" placeholder="City / Town *">
                                        </div>
                                        <div class="form-group">
                                            <input required="" type="text" name="shipping_state" placeholder="State / County *">
                                        </div>
                                        <div class="form-group">
                                            <input required="" type="text" name="shipping_zipcode" placeholder="Postcode / ZIP *">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-20">
                                <h5>Additional information</h5>
                            </div>
                            <div class="form-group mb-30">
                                <textarea rows="5" name="order_notes" placeholder="Order notes"></textarea>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="order_review">
                                <div class="mb-20">
                                    <h4>Your Orders</h4>
                                </div>
                                <div class="table-responsive order_table text-center">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th colspan="2">Product</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cartItems as $item)
                                                <tr>
                                                    <td class="image product-thumbnail">
                                                        <img src="{{ asset('uploads/products/' . $item->product->main_image) }}"
                                                            alt="{{ $item->product->name }}">
                                                    </td>
                                                    <td>
                                                        <h5><a
                                                                href="{{ route('frontend.productDetail', $item->product) }}">{{ $item->product->name }}</a>
                                                        </h5>
                                                        <span class="product-qty">x {{ $item->quantity }}</span><br>
                                                        <span class="product-qty">color {{ $item->color_name }}</span>

                                                    </td>
                                                    <td>Rs. {{ $item->total_price }}</td>
                                                </tr>
                                            @empty
                                                @if (!isset($prescription))
                                                    <tr>
                                                        <td colspan="3">Your cart is empty</td>
                                                    </tr>
                                                @endif
                                            @endforelse

                                            @if (isset($prescription) && $prescription)
                                                <tr>
                                                    <td class="image product-thumbnail">
                                                        <img src="{{ asset('uploads/products/' . $prescription->product->main_image) }}"
                                                            alt="{{ $prescription->product->name }}">
                                                    </td>
                                                    <td>
                                                        <h5><a
                                                                href="{{ route('frontend.productDetail', $prescription->product) }}">
                                                                {{ $prescription->product->name }} (with Prescription)
                                                            </a></h5>
                                                        <div class="small text-muted">
                                                            @if($prescription->lens_type)
                                                                <div>Lens Type: {{ $prescription->lens_type }}</div>
                                                            @endif

                                                            @if ($prescription->lens_feature)
                                                                <div>Feature: {{ $prescription->lens_feature }}</div>
                                                            @endif

                                                            @if ($prescription->lens_option)
                                                                <div>Option: {{ $prescription->lens_option }}</div>
                                                            @endif
                                                        </div>
                                                        <div class="small text-muted">
                                                            @php
                                                                $prescriptionData = json_decode($prescription->prescription_data, true);
                                                            @endphp

                                                            @if ($prescription->lens_type == 'Reading')
                                                                @if (isset($prescriptionData['readingMagnification']))
                                                                    <div>Magnification Strength:
                                                                        +{{ $prescriptionData['readingMagnification'] }}</div>
                                                                @endif
                                                            @elseif($prescription->lens_type != 'Non-Prescription')
                                                                @if (isset($prescriptionData['od']) || isset($prescriptionData['os']))
                                                                    <!-- Right Eye (OD) -->
                                                                    @if(isset($prescriptionData['od']['sph']) || isset($prescriptionData['od']['cyl']) || isset($prescriptionData['od']['axis']))
                                                                        <div class="mt-2"><strong>Right Eye (OD):</strong></div>

                                                                        @if(isset($prescriptionData['od']['sph']))
                                                                            <div>SPH: {{ $prescriptionData['od']['sph'] }}</div>
                                                                        @endif

                                                                        @if(isset($prescriptionData['od']['cyl']))
                                                                            <div>CYL: {{ $prescriptionData['od']['cyl'] }}</div>
                                                                        @endif

                                                                        @if(isset($prescriptionData['od']['axis']))
                                                                            <div>AXIS: {{ $prescriptionData['od']['axis'] }}</div>
                                                                        @endif

                                                                        @if (isset($prescriptionData['od']['add']))
                                                                            <div>ADD: {{ $prescriptionData['od']['add'] }}</div>
                                                                        @endif
                                                                    @endif

                                                                    <!-- Left Eye (OS) -->
                                                                    @if(isset($prescriptionData['os']['sph']) || isset($prescriptionData['os']['cyl']) || isset($prescriptionData['os']['axis']))
                                                                        <div class="mt-2"><strong>Left Eye (OS):</strong></div>

                                                                        @if(isset($prescriptionData['os']['sph']))
                                                                            <div>SPH: {{ $prescriptionData['os']['sph'] }}</div>
                                                                        @endif

                                                                        @if(isset($prescriptionData['os']['cyl']))
                                                                            <div>CYL: {{ $prescriptionData['os']['cyl'] }}</div>
                                                                        @endif

                                                                        @if(isset($prescriptionData['os']['axis']))
                                                                            <div>AXIS: {{ $prescriptionData['os']['axis'] }}</div>
                                                                        @endif

                                                                        @if (isset($prescriptionData['os']['add']))
                                                                            <div>ADD: {{ $prescriptionData['os']['add'] }}</div>
                                                                        @endif
                                                                    @endif

                                                                    @if (isset($prescriptionData['pd']) && $prescriptionData['pd'])
                                                                        <div class="mt-2"><strong>PD:</strong> {{ $prescriptionData['pd'] }}
                                                                        </div>
                                                                    @endif

                                                                    @if (isset($prescriptionData['pdDual']) && ($prescriptionData['pdDual']['right'] || $prescriptionData['pdDual']['left']))
                                                                        <div class="mt-2"><strong>Dual PD:</strong></div>

                                                                        @if($prescriptionData['pdDual']['right'])
                                                                            <div>Right: {{ $prescriptionData['pdDual']['right'] }}</div>
                                                                        @endif

                                                                        @if($prescriptionData['pdDual']['left'])
                                                                            <div>Left: {{ $prescriptionData['pdDual']['left'] }}</div>
                                                                        @endif
                                                                    @endif
                                                                @endif
                                                            @endif

                                                            <!-- Show uploaded prescription image if available -->
                                                            @if ($prescription->prescription_type == 'upload' && $prescription->prescription_image)
                                                                <div class="mt-3">
                                                                    <strong>Prescription Image:</strong>
                                                                    <div class="mt-2">
                                                                        <img src="{{ asset($prescription->prescription_image) }}"
                                                                            alt="Prescription Image"
                                                                            class="img-fluid rounded border"
                                                                            style="max-height: 200px;">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>Rs. {{ $prescription->total_price }}</td>
                                                </tr>
                                            @endif

                                            @if (isset($lensesPrescription) && $lensesPrescription)
                                                <tr>
                                                    <td class="image product-thumbnail">
                                                        <img src="{{ asset('uploads/products/' . $lensesPrescription->product->main_image) }}"
                                                            alt="{{ $lensesPrescription->product->name }}">
                                                    </td>
                                                    <td>
                                                        <h5>
                                                            <a
                                                                href="{{ route('frontend.productDetail', $lensesPrescription->product) }}">
                                                                {{ $lensesPrescription->product->name }} (Lenses
                                                                Prescription)
                                                            </a>
                                                        </h5>
                                                        <div class="small text-muted">

                                                            @isset($lensesPrescription->sph_right)
                                                                <div>SPH Right: {{ $lensesPrescription->sph_right }}</div>
                                                            @endisset

                                                            @isset($lensesPrescription->sph_left)
                                                                <div>SPH Left: {{ $lensesPrescription->sph_left }}</div>
                                                            @endisset

                                                            @isset($lensesPrescription->sph)
                                                                <div>SPH: {{ $lensesPrescription->sph }}</div>
                                                            @endisset

                                                            @isset($lensesPrescription->cyl)
                                                                <div>CYL: {{ $lensesPrescription->cyl }}</div>
                                                            @endisset

                                                            @isset($lensesPrescription->axis)
                                                                <div>AXIS: {{ $lensesPrescription->axis }}</div>
                                                            @endisset

                                                            @isset($lensesPrescription->quantity)
                                                                <div>Quantity: {{ $lensesPrescription->quantity }}</div>
                                                            @endisset
                                                        </div>
                                                    </td>
                                                    <td>Rs. {{ $lensesPrescription->total_price }}</td>
                                                </tr>
                                            @endif
                                            @php
                                                $cartTotal = $cartItems->sum('total_price');
                                                $prescriptionTotal = isset($prescription)
                                                    ? $prescription->total_price
                                                    : 0;
                                                $lensesPrescriptionTotal = isset($lensesPrescription)
                                                    ? $lensesPrescription->total_price
                                                    : 0;
                                                $grandTotal =
                                                    $cartTotal + $prescriptionTotal + $lensesPrescriptionTotal;
                                            @endphp

                                            <tr>
                                                <th>SubTotal</th>
                                                <td class="product-subtotal" colspan="2">Rs. {{ $cartTotal }}</td>
                                            </tr>

                                            @if (isset($lensesPrescription) && $lensesPrescription)
                                                <tr>
                                                    <th>Lenses Prescription</th>
                                                    <td colspan="2">Rs. {{ $lensesPrescription->total_price }}</td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <th>Shipping</th>
                                                <td colspan="2"><em>Free Shipping</em></td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td colspan="2" class="product-subtotal">
                                                    <span class="font-xl text-brand fw-900">Rs. {{ $grandTotal }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                <div class="payment_method">
                                    <div class="mb-25">
                                        <h5>Payment</h5>
                                    </div>
                                    <div class="payment_option">
                                        <div class="custome-radio">
                                            <input class="form-check-input" required="" type="radio" name="payment_option"
                                                id="exampleRadios3" value="cash_on_delivery" checked="">
                                            <label class="form-check-label" for="exampleRadios3" data-bs-toggle="collapse"
                                                data-target="#bankTranfer" aria-controls="bankTranfer">Cash On
                                                Delivery</label>
                                        </div>
                                        <div class="custome-radio">
                                            <input class="form-check-input" required="" type="radio" name="payment_option"
                                                id="exampleRadios2" value="jazzchash">
                                            <label class="form-check-label" for="exampleRadios2" data-bs-toggle="collapse"
                                                data-target="#jazzchash" aria-controls="jazzchash">JazzChash</label>
                                        </div>
                                        {{-- <div class="custome-radio">
                                            <input class="form-check-input" required="" type="radio" name="payment_option"
                                                id="exampleRadios4" value="paypal">
                                            <label class="form-check-label" for="exampleRadios4" data-bs-toggle="collapse"
                                                data-target="#paypal" aria-controls="paypal">Paypal</label>
                                        </div> --}}
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-fill-out btn-block mt-30">Place Order</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </section>
    </main>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Check if we came from prescription page
            const urlParams = new URLSearchParams(window.location.search);
            const prescriptionId = urlParams.get('prescription_id');

            if (prescriptionId) {
                // Highlight that prescription has been added
                toastr.success('Prescription added successfully');
            }

            // Make sure there's no preventDefault() on form submission
            $('form').on('submit', function () {
                // You can add validation here if needed
                return true; // Allow form submission
            });
        });
    </script>
@endsection