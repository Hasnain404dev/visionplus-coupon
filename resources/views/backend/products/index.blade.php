

@extends('backend.layouts.app')

@section('content')
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Products List</h2>
            {{-- <p>Lorem ipsum dolor sit amet.</p> --}}
        </div>
        <div>
            <a href="#" class="btn btn-light rounded font-md">Export</a>
            {{-- <a href="#" class="btn btn-light rounded  font-md">Import</a> --}}
            <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-sm rounded">Create new</a>
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
    </div>
    <div class="card mb-4">
        <header class="card-header">
            <div class="row align-items-center">
                <div class="col-md-2 col-6">
                    <form action="{{ route('admin.products') }}" method="GET" id="dateFilterForm">
                        <input
                            type="date"
                            name="date_filter"
                            class="form-control"
                            value="{{ request('date_filter', date('Y-m-d')) }}"
                            onchange="this.form.submit()"
                        >
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                    </form>
                </div>
                <div class="col-md-3 col-12 me-auto mb-md-0 mb-3"></div>
                <div class="col-md-2 col-6">
                    <form action="{{ route('admin.products') }}" method="GET">
                        <select class="form-select" name="status" onchange="this.form.submit()">
                            <option value="">All Products</option>
                            <option value="Hot Selling" {{ request('status') == 'Hot Selling' ? 'selected' : '' }}>Hot Selling</option>
                            <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                        </select>
                    </form>
                </div>
            </div>
        </header> <!-- card-header end// -->
        <div class="card-body">
            @forelse($products as $key => $product)
                <article class="itemlist">
                    <div class="row align-items-center">
                        <div class="col col-check flex-grow-0">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-8 flex-grow-1 col-name">
                            <a class="itemside" href="#">
                                <div class="left">
                                    @if ($product->main_image)
                                    <img src="{{ asset('uploads/products/' . $product->main_image) }}" class="img-sm img-thumbnail">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </div>
                                <div class="info">
                                    <h6 class="mb-0">{{ $product->name }}</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-4 col-price"> <span>{{ $product->price }} PKR</span> </div>
                        <div class="col-lg-2 col-sm-2 col-4 col-status">
                            <span class="badge rounded-pill alert-success">{{ $product->category }}</span>
                        </div>
                        <div class="col-lg-1 col-sm-2 col-4 col-date">
                            <span>{{ $product->tags }}</span>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-4 col-action text-end">
                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm font-sm rounded btn-brand">
                                <i class="material-icons md-edit"></i> Edit
                            </a>
                            <a href="{{ route('virtual.try.on', $product->id) }}" class="btn btn-sm btn-primary">
                                <i class="material-icons md-camera_front"></i> Virtual Try-On
                            </a>
                            <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm font-sm btn-light rounded">
                                    <i class="material-icons md-delete_forever"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div> <!-- row .// -->
                </article> <!-- itemlist  .// -->
            @empty
                <tr>
                    <td colspan="7" class="text-center">No products found.</td>
                </tr>
            @endforelse
        </div> <!-- card-body end// -->
    </div> <!-- card end// -->
    <div class="pagination-area mt-30 mb-50">
        {{ $products->links() }}
    </div>
@endsection





