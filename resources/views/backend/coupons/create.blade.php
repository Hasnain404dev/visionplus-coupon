@extends('backend.layouts.app')

@section('content')
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Create New Coupon</h2>
        </div>
        <div>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-light btn-sm rounded">
                <i class="material-icons md-arrow_back"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Coupon Code *</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                               value="{{ old('code') }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Unique code (e.g., SALE11, NEWUSER20)</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" 
                               placeholder="e.g., 11.11 Sale">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount Type *</label>
                        <select name="discount_type" class="form-select" required id="discount_type">
                            <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount Value *</label>
                        <input type="number" name="discount_value" class="form-control" 
                               value="{{ old('discount_value') }}" step="0.01" min="0" required>
                        <small class="text-muted" id="discount_hint">Enter percentage (e.g., 15 for 15%)</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Minimum Order Amount</label>
                        <input type="number" name="min_order_amount" class="form-control" 
                               value="{{ old('min_order_amount') }}" step="0.01" min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apply On *</label>
                        <select name="apply_on" class="form-select" required id="apply_on">
                            <option value="cart" {{ old('apply_on') == 'cart' ? 'selected' : '' }}>Entire Cart</option>
                            <option value="category" {{ old('apply_on') == 'category' ? 'selected' : '' }}>Category</option>
                            <option value="product" {{ old('apply_on') == 'product' ? 'selected' : '' }}>Product</option>
                            <option value="user" {{ old('apply_on') == 'user' ? 'selected' : '' }}>User Specific</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="category_field" style="display:none;">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="product_field" style="display:none;">
                        <label class="form-label">Product *</label>
                        <select name="product_id" class="form-select">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 mb-3" id="user_field" style="display:none;">
                        <label class="form-label">Assigned Users</label>
                        <select name="assigned_users[]" class="form-select" multiple size="5">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ in_array($user->id, old('assigned_users', [])) ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple users</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Valid From</label>
                        <input type="datetime-local" name="valid_from" class="form-control" 
                               value="{{ old('valid_from') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Valid Until</label>
                        <input type="datetime-local" name="valid_until" class="form-control" 
                               value="{{ old('valid_until') }}" id="valid_until">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">OR Valid For (Days)</label>
                        <input type="number" name="valid_days" class="form-control" 
                               value="{{ old('valid_days') }}" min="1" id="valid_days">
                        <small class="text-muted">Leave blank if using specific dates</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usage Limit</label>
                        <input type="number" name="usage_limit" class="form-control" 
                               value="{{ old('usage_limit') }}" min="1">
                        <small class="text-muted">Leave blank for unlimited</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Per Customer Limit</label>
                        <input type="number" name="per_customer_limit" class="form-control" 
                               value="{{ old('per_customer_limit') }}" min="1">
                        <small class="text-muted">How many times a single customer can use this</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" 
                                   {{ old('status', true) ? 'checked' : '' }}>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Create Coupon</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Show/hide fields based on apply_on
    $('#apply_on').on('change', function() {
        const value = $(this).val();
        $('#category_field').toggle(value === 'category');
        $('#product_field').toggle(value === 'product');
        $('#user_field').toggle(value === 'user');
    }).trigger('change');

    // Update discount hint
    $('#discount_type').on('change', function() {
        const hint = $(this).val() === 'percentage' 
            ? 'Enter percentage (e.g., 15 for 15%)' 
            : 'Enter fixed amount (e.g., 500 for Rs. 500)';
        $('#discount_hint').text(hint);
    }).trigger('change');

    // Handle valid_days
    $('#valid_days').on('input', function() {
        if ($(this).val()) {
            $('#valid_until').prop('disabled', true);
        } else {
            $('#valid_until').prop('disabled', false);
        }
    });

    $('#valid_until').on('input', function() {
        if ($(this).val()) {
            $('#valid_days').val('');
        }
    });
</script>
@endpush

