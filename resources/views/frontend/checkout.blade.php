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
                                <form method="post" action="{{ url('login') }}">
                                    @csrf
                                    <div class="form-group">
                                        <input type="text" name="email" placeholder="Username Or Email">
                                    </div>
                                    {{-- <div class="form-group">
                                        <input type="password" name="password" placeholder="Password">
                                    </div> --}}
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
                        <div class="coupon_form border rounded p-4" id="coupon">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fi-rs-label mr-10"></i>
                                <div>
                                    <span class="text-muted d-block">Have a coupon?</span>
                                    <strong>Enter your code below</strong>
                                </div>
                            </div>
                            <p class="mb-3 font-sm">If you have a coupon code, please apply it below.</p>
                            <form id="coupon-form" method="post" onsubmit="return false;">
                                @csrf
                                <div class="form-group mb-3">
                                    <input type="text" id="coupon_code" name="coupon_code_temp"
                                        placeholder="Enter Coupon Code..." class="form-control" required autocomplete="off">
                                    <div id="coupon_message" class="mt-2"></div>
                                </div>
                                <div class="form-group d-flex gap-2">
                                    <button type="button" class="btn btn-md btn-brand flex-grow-1" id="apply_coupon_btn">
                                        Apply Coupon
                                    </button>
                                    <button type="button" class="btn btn-md btn-danger" id="remove_coupon_btn" style="display:none;">
                                        Remove
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="divider mt-50 mb-50"></div>
                    </div>
                </div>
                <form method="post" action="{{ route('frontend.placeOrder') }}" id="checkout-form">
                    @csrf
                    <input type="hidden" name="coupon_code" id="coupon_code_input" value="">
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
                                <input type="text" name="billing_address" placeholder="Address">
                            </div>
                            <div class="form-group">
                                <input type="text" name="billing_address2"  placeholder="Address line2">
                            </div>
                            <div class="form-group">
                                <input  type="text" name="city" placeholder="City / Town">
                            </div>
                            <div class="form-group">
                                <input  type="text" name="state" placeholder="State / County">
                            </div>
                            <div class="form-group">
                                <input  type="text" name="zipcode" placeholder="Postcode / ZIP">
                            </div>
                            <div class="form-group">
                                <input required="" type="text" name="phone" placeholder="Phone *">
                            </div>
                            <div class="form-group">
                                <input type="text" name="email" placeholder="Email address">
                            </div>
                            {{-- <div class="ship_detail">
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
                                            <input type="text" name="shipping_address"  placeholder="Address *">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="shipping_address2" 
                                                placeholder="Address line2">
                                        </div>
                                        <div class="form-group">
                                            <input  type="text" name="shipping_city" placeholder="City / Town *">
                                        </div>
                                        <div class="form-group">
                                            <input  type="text" name="shipping_state" placeholder="State / County *">
                                        </div>
                                        <div class="form-group">
                                            <input  type="text" name="shipping_zipcode" placeholder="Postcode / ZIP *">
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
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
                                                <td class="product-subtotal" colspan="2">Rs. <span id="subtotal">{{ $cartTotal }}</span></td>
                                            </tr>

                                            @if (isset($lensesPrescription) && $lensesPrescription)
                                                <tr>
                                                    <th>Lenses Prescription</th>
                                                    <td colspan="2">Rs. {{ $lensesPrescription->total_price }}</td>
                                                </tr>
                                            @endif

                                            <tr id="coupon_discount_row" style="display:none;">
                                                <th>Coupon Discount (<span id="coupon_code_display"></span>)</th>
                                                <td colspan="2" class="text-success">
                                                    -Rs. <span id="coupon_discount_amount">0</span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>Shipping</th>
                                                <td colspan="2"><em>Free Shipping</em></td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td colspan="2" class="product-subtotal">
                                                    <span class="font-xl text-brand fw-900">Rs. <span id="grand_total">{{ $grandTotal }}</span></span>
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

@push('scripts')
    <script>
        // Provide original grand total for external coupon script
        window.originalGrandTotal = (function(){
            var el = document.getElementById('grand_total');
            if(!el) return null;
            var num = parseFloat(el.textContent.replace(/[^0-9.]/g,''));
            return isNaN(num) ? null : num.toFixed(2);
        })();
        
        // Debug: Verify elements exist
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Checkout: DOM loaded');
            console.log('Checkout: Apply button exists?', !!document.getElementById('apply_coupon_btn'));
            console.log('Checkout: Coupon input exists?', !!document.getElementById('coupon_code'));
            console.log('Checkout: Coupon form exists?', !!document.getElementById('coupon-form'));
            console.log('Checkout: CSRF token exists?', !!document.querySelector('meta[name="csrf-token"]'));
        });
    </script>
    <script>
        (function () {
            var APPLY_ENDPOINT = '{{ url('/api/validate-coupon') }}';
            var REMOVE_ENDPOINT = '{{ url('/api/remove-coupon') }}';
            var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '{{ csrf_token() }}';
            var state = { applying: false, originalTotal: null };

            function $(id) { return document.getElementById(id); }
            function getElements() {
                return {
                    input: $('coupon_code'),
                    message: $('coupon_message'),
                    applyBtn: $('apply_coupon_btn'),
                    removeBtn: $('remove_coupon_btn'),
                    subtotal: $('subtotal'),
                    grandTotal: $('grand_total'),
                    discountRow: $('coupon_discount_row'),
                    discountAmount: $('coupon_discount_amount'),
                    codeDisplay: $('coupon_code_display'),
                    hiddenField: $('coupon_code_input')
                };
            }

            function initState(els) {
                if (els.grandTotal && state.originalTotal === null) {
                    var val = parseFloat(els.grandTotal.textContent.replace(/[^0-9.]/g, ''));
                    state.originalTotal = isNaN(val) ? 0 : val;
                }
            }

            function setMessage(els, type, text) {
                if (!els.message) return;
                var classes = { success: 'text-success', error: 'text-danger', info: 'text-info', warning: 'text-warning' };
                els.message.className = classes[type] || '';
                els.message.textContent = text || '';
            }

            function toggleButtons(els, applied) {
                if (els.applyBtn) {
                    els.applyBtn.disabled = state.applying;
                    els.applyBtn.style.display = applied ? 'none' : 'inline-block';
                }
                if (els.removeBtn) {
                    els.removeBtn.style.display = applied ? 'inline-block' : 'none';
                    els.removeBtn.disabled = state.applying && applied;
                }
                if (els.input) {
                    els.input.readOnly = applied;
                }
            }

            function updateTotals(els, discount, newTotal) {
                if (els.discountAmount) {
                    els.discountAmount.textContent = Number(discount || 0).toFixed(2);
                }
                if (els.discountRow) {
                    els.discountRow.style.display = discount > 0 ? '' : 'none';
                }
                if (els.grandTotal && newTotal !== undefined) {
                    els.grandTotal.textContent = Number(newTotal).toFixed(2);
                }
            }

            function resetUI(els) {
                updateTotals(els, 0, state.originalTotal);
                toggleButtons(els, false);
                if (els.codeDisplay) els.codeDisplay.textContent = '';
                if (els.hiddenField) els.hiddenField.value = '';
                if (els.input) {
                    els.input.value = '';
                    els.input.focus();
                }
                setMessage(els, '', '');
            }

            function handleApply(e) {
                e.preventDefault();
                var els = getElements();
                initState(els);
                var code = (els.input ? els.input.value.trim() : '').toUpperCase();

                if (!code) {
                    setMessage(els, 'error', 'Please enter a coupon code');
                    if (els.input) els.input.focus();
                    return;
                }

                state.applying = true;
                toggleButtons(els, false);
                setMessage(els, 'info', 'Checking coupon...');

                fetch(APPLY_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ code: code })
                })
                .then(function (resp) { return resp.json().then(function (body) { return { ok: resp.ok, body: body }; }); })
                .then(function (res) {
                    if (res.ok && res.body && res.body.success) {
                        updateTotals(els, res.body.discount_amount, res.body.new_total);
                        toggleButtons(els, true);
                        setMessage(els, 'success', res.body.message || 'Coupon applied');
                        if (els.codeDisplay) els.codeDisplay.textContent = code;
                        if (els.hiddenField) els.hiddenField.value = code;
                    } else {
                        setMessage(els, 'error', (res.body && res.body.message) || 'Invalid coupon');
                        if (els.input) {
                            els.input.focus();
                            els.input.select();
                        }
                    }
                })
                .catch(function (err) {
                    console.error('Coupon apply error', err);
                    setMessage(els, 'error', 'Network error. Please try again.');
                })
                .finally(function () {
                    state.applying = false;
                    toggleButtons(els, !!(els.hiddenField && els.hiddenField.value));
                });
            }

            function handleRemove(e) {
                e.preventDefault();
                var els = getElements();
                setMessage(els, 'info', 'Removing coupon...');

                fetch(REMOVE_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ code: els.hiddenField ? els.hiddenField.value : '' })
                })
                .catch(function () { /* ignore errors, just reset UI */ })
                .finally(function () {
                    resetUI(els);
                    setMessage(els, 'success', 'Coupon removed');
                });
            }

            function bind() {
                var els = getElements();
                initState(els);

                if (els.applyBtn && !els.applyBtn.hasAttribute('data-simple-handler')) {
                    els.applyBtn.addEventListener('click', handleApply);
                    els.applyBtn.setAttribute('data-simple-handler', 'true');
                }
                if (els.removeBtn && !els.removeBtn.hasAttribute('data-simple-handler')) {
                    els.removeBtn.addEventListener('click', handleRemove);
                    els.removeBtn.setAttribute('data-simple-handler', 'true');
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bind);
            } else {
                bind();
            }
        })();
    </script>
@endpush