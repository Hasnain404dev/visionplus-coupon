@extends('backend.layouts.app')

@section('content')
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Order detail</h2>
            <p>Details for Order ID: {{ $order->order_number }}</p>
        </div>
    </div>
    <div class="card">
        <header class="card-header">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 mb-lg-0 mb-15">
                    <span>
                        <i class="material-icons md-calendar_today"></i> <b>{{ $order->created_at->format('D, M d, Y, h:ia') }}</b>
                    </span> <br>
                    <small class="text-muted">Order ID: {{ $order->order_number }}</small>
                </div>
                <div class="col-lg-6 col-md-6 ms-auto text-md-end">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select class="form-select d-inline-block mb-lg-0 mb-15 mw-200" name="status">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                    <a class="btn btn-secondary print ms-2" href="javascript:window.print()"><i class="icon material-icons md-print"></i></a>
                </div>
            </div>
        </header> <!-- card-header end// -->
        <div class="card-body">
            <div class="row mb-50 mt-20 order-info-wrap">
                <div class="col-md-4">
                    <article class="icontext align-items-start">
                        <span class="icon icon-sm rounded-circle bg-primary-light">
                            <i class="text-primary material-icons md-person"></i>
                        </span>
                        <div class="text">
                            <h6 class="mb-1">Customer</h6>
                            <p class="mb-1">
                                {{ $order->first_name }} {{ $order->last_name }} <br>
                                {{ $order->email }} <br>
                                {{ $order->phone }}
                            </p>
                            @if($order->user_id)
                                <a href="{{ route('admin.customers.detail', $order->user_id) }}">View profile</a>
                            @endif
                        </div>
                    </article>
                </div> <!-- col// -->
                <div class="col-md-4">
                    <article class="icontext align-items-start">
                        <span class="icon icon-sm rounded-circle bg-primary-light">
                            <i class="text-primary material-icons md-local_shipping"></i>
                        </span>
                        <div class="text">
                            <h6 class="mb-1">Order info</h6>
                            <p class="mb-1">
                                Payment Method: {{ $order->payment_method }} <br>
                                Status: {{ ucfirst($order->status) }}
                            </p>
                        </div>
                    </article>
                </div> <!-- col// -->
                <div class="col-md-4">
                    <article class="icontext align-items-start">
                        <span class="icon icon-sm rounded-circle bg-primary-light">
                            <i class="text-primary material-icons md-place"></i>
                        </span>
                        <div class="text">
                            <h6 class="mb-1">Deliver to</h6>
                            <p class="mb-1">
                                @if($order->different_shipping)
                                    {{ $order->shipping_address }}, {{ $order->shipping_address2 ? $order->shipping_address2 . ', ' : '' }}
                                    {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zipcode }}<br>
                                    {{ $order->shipping_country }}
                                @else
                                    {{ $order->address }}, {{ $order->address2 ? $order->address2 . ', ' : '' }}
                                    {{ $order->city }}, {{ $order->state }} {{ $order->zipcode }}<br>
                                    {{ $order->country }}
                                @endif
                            </p>
                        </div>
                    </article>
                </div> <!-- col// -->
            </div> <!-- row // -->
            <div class="row">
                <div class="col-lg-7">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="40%">Product</th>
                                    <th width="20%">Unit Price</th>
                                    <th width="20%">Quantity</th>
                                    <th width="20%" class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <a class="itemside" href="{{ route('admin.product.edit', $item->product_id) }}">
                                            <div class="left">
                                                @if($item->product && $item->product->main_image)
                                                    <img src="{{ asset('uploads/products/' . $item->product->main_image) }}"
                                                        width="40" height="40" class="img-xs" alt="{{ $item->product->name }}">
                                                @else
                                                    <div class="img-xs bg-secondary rounded" style="width: 40px; height: 40px;"></div>
                                                @endif
                                            </div>
                                            <div class="info"> {{ $item->product ? $item->product->name : 'Product not found' }} </div>
                                        </a>
                                        @if($item->prescription)
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#prescriptionModal{{ $item->id }}">
                                                    <i class="material-icons md-visibility"></i> View Prescription
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td> {{ number_format($item->price, 2) }} PKR </td>
                                    <td> {{ $item->quantity }} </td>
                                    <td class="text-end"> {{ number_format($item->total, 2) }} PKR </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4">
                                        <article class="float-end">
                                            <dl class="dlist">
                                                <dt>Subtotal:</dt>
                                                <dd>{{ number_format($order->total_amount, 2) }} PKR</dd>
                                            </dl>
                                            <dl class="dlist">
                                                <dt>Grand total:</dt>
                                                <dd> <b class="h5">{{ number_format($order->total_amount, 2) }} PKR</b> </dd>
                                            </dl>
                                            <dl class="dlist">
                                                <dt class="text-muted">Status:</dt>
                                                <dd>
                                                    @php
                                                        $statusClass = [
                                                            'pending' => 'alert-warning text-warning',
                                                            'processing' => 'alert-info text-info',
                                                            'completed' => 'alert-success text-success',
                                                            'cancelled' => 'alert-danger text-danger',
                                                        ][$order->status ?? 'pending'];
                                                    @endphp
                                                    <span class="badge rounded-pill {{ $statusClass }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </dd>
                                            </dl>
                                        </article>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div> <!-- table-responsive// -->
                </div> <!-- col// -->
                <div class="col-lg-1"></div>
                <div class="col-lg-4">
                    <div class="box shadow-sm bg-light">
                        <h6 class="mb-15">Payment info</h6>
                        <p>
                            Payment Method: {{ $order->payment_method }} <br>
                            @if($order->company_name)
                                Company: {{ $order->company_name }} <br>
                            @endif
                            Phone: {{ $order->phone }}
                        </p>
                    </div>
                    @if($order->order_notes)
                    <div class="h-25 pt-4">
                        <div class="mb-3">
                            <label>Order Notes</label>
                            <div class="form-control bg-light">{{ $order->order_notes }}</div>
                        </div>
                    </div>
                    @endif
                    <div class="h-25 pt-4">
                        <div class="mb-3">
                            <label>Admin Notes</label>
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <textarea class="form-control" name="admin_notes" placeholder="Add admin notes here">{{ $order->admin_notes ?? '' }}</textarea>
                                <button type="submit" class="btn btn-primary mt-3">Save Notes</button>
                            </form>
                        </div>
                    </div>
                </div> <!-- col// -->
            </div>
        </div> <!-- card-body end// -->
    </div> <!-- card end// -->

    <!-- Prescription Modals -->
    @foreach($order->items as $item)
        @if($item->prescription)
            <div class="modal fade" id="prescriptionModal{{ $item->id }}" tabindex="-1" aria-labelledby="prescriptionModalLabel{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="prescriptionModalLabel{{ $item->id }}">Prescription Details for {{ $item->product ? $item->product->name : 'Product' }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Prescription Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>Lens Type:</strong> {{ $item->prescription->lens_type }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Lens Feature:</strong> {{ $item->prescription->lens_feature ?: 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>Lens Option:</strong> {{ $item->prescription->lens_option ?: 'N/A' }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Lens Price:</strong> {{ number_format($item->prescription->lens_price, 2) }} PKR
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>Prescription Type:</strong> {{ ucfirst($item->prescription->prescription_type) }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Total Price:</strong> {{ number_format($item->prescription->total_price, 2) }} PKR
                                                </div>
                                            </div>

                                            @if($item->prescription->prescription_type == 'manual')
                                                <div class="mt-4">
                                                    <h6>Prescription Details</h6>
                                                    @php
                                                        $prescriptionData = json_decode($item->prescription->prescription_data, true);
                                                    @endphp

                                                    @if($item->prescription->lens_type == 'Reading')
                                                        <div class="alert alert-info">
                                                            <strong>Magnification Strength:</strong>
                                                            {{ isset($prescriptionData['magnificationStrength']) ? '+' . $prescriptionData['magnificationStrength'] : 'N/A' }}
                                                        </div>
                                                    @elseif($item->prescription->lens_type != 'Non-Prescription')
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th></th>
                                                                    <th>SPH</th>
                                                                    <th>CYL</th>
                                                                    <th>AXIS</th>
                                                                    <th>ADD</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if(isset($prescriptionData['rightEye']))
                                                                <tr>
                                                                    <td><strong>Right Eye (OD)</strong></td>
                                                                    <td>{{ $prescriptionData['rightEye']['sph'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['rightEye']['cyl'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['rightEye']['axis'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['rightEye']['add'] ?? 'N/A' }}</td>
                                                                </tr>
                                                                @endif
                                                                @if(isset($prescriptionData['leftEye']))
                                                                <tr>
                                                                    <td><strong>Left Eye (OS)</strong></td>
                                                                    <td>{{ $prescriptionData['leftEye']['sph'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['leftEye']['cyl'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['leftEye']['axis'] ?? 'N/A' }}</td>
                                                                    <td>{{ $prescriptionData['leftEye']['add'] ?? 'N/A' }}</td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>

                                                        @if(isset($prescriptionData['pupillaryDistance']))
                                                            <div class="mt-3">
                                                                <strong>Pupillary Distance:</strong>
                                                                @if(isset($prescriptionData['pupillaryDistance']['single']))
                                                                    {{ $prescriptionData['pupillaryDistance']['single'] }} mm
                                                                @elseif(isset($prescriptionData['pupillaryDistance']['right']) && isset($prescriptionData['pupillaryDistance']['left']))
                                                                    Right: {{ $prescriptionData['pupillaryDistance']['right'] }} mm,
                                                                    Left: {{ $prescriptionData['pupillaryDistance']['left'] }} mm
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endif

                                            @if($item->prescription->image_uploaded && $item->prescription->prescription_image)
                                                <div class="mt-4">
                                                    <h6>Uploaded Prescription Image</h6>
                                                    <div class="text-center">
                                                        <img src="{{ asset('uploads/prescriptions/' . $item->prescription->prescription_image) }}"
                                                            class="img-fluid" style="max-height: 400px;" alt="Prescription Image">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            @if($item->prescription->image_uploaded && $item->prescription->prescription_image)
                                <a href="{{ asset('uploads/prescriptions/' . $item->prescription->prescription_image) }}"
                                   class="btn btn-primary" download>Download Prescription Image</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection


