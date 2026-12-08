@extends('layouts.admin')

@section('title', $coupon->exists ? 'Edit coupon' : 'New coupon')

@section('content')
    <h1>{{ $coupon->exists ? 'Edit coupon' : 'New coupon' }}</h1>
    <form method="post" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" style="display:grid;gap:0.75rem;max-width:640px;background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;margin-top:1rem;">
        @csrf
        @if ($coupon->exists)
            @method('PUT')
        @endif

        <div>
            <label>Promo code</label>
            <input class="form-control" name="code" value="{{ old('code', $coupon->code) }}" required placeholder="WINTER25">
        </div>
        <div>
            <label>Title (shown to customer)</label>
            <input class="form-control" name="title" value="{{ old('title', $coupon->title) }}" required>
        </div>
        <div>
            <label>Description</label>
            <textarea class="form-control" name="description" rows="3">{{ old('description', $coupon->description) }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div>
                <label>Discount type</label>
                <select class="form-control" name="discount_type" id="coupon-discount-type">
                    <option value="percent" @selected(old('discount_type', $coupon->discount_type) === 'percent')>Percent %</option>
                    <option value="fixed" @selected(old('discount_type', $coupon->discount_type) === 'fixed')>Fixed ₹</option>
                </select>
            </div>
            <div>
                <label>Value</label>
                <input class="form-control" type="number" step="0.01" min="0.01" name="discount_value" value="{{ old('discount_value', $coupon->discount_value ?: '') }}" required>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div id="coupon-max-discount-wrap">
                <label>Max discount (₹, percent only)</label>
                <input class="form-control" type="number" step="0.01" min="0" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}">
            </div>
            <div>
                <label>Min order (₹)</label>
                <input class="form-control" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount ?? 0) }}">
            </div>
        </div>
        <div>
            <label>Applies to</label>
            <select class="form-control" name="scope" id="coupon-scope">
                <option value="all" @selected(old('scope', $coupon->scope) === 'all')>All tour packages</option>
                <option value="package" @selected(old('scope', $coupon->scope) === 'package')>Single package</option>
                <option value="category" @selected(old('scope', $coupon->scope) === 'category')>Category / destination</option>
            </select>
        </div>
        <div id="coupon-package-wrap">
            <label>Package</label>
            <select class="form-control" name="tour_package_id">
                <option value="">—</option>
                @foreach ($packages as $pkg)
                    <option value="{{ $pkg->id }}" @selected((string) old('tour_package_id', $coupon->tour_package_id) === (string) $pkg->id)>{{ $pkg->title }}</option>
                @endforeach
            </select>
        </div>
        <div id="coupon-category-wrap">
            <label>Category</label>
            <select class="form-control" name="category_id">
                <option value="">—</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) old('category_id', $coupon->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div>
                <label>Starts at</label>
                <input class="form-control" type="datetime-local" name="starts_at" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}">
            </div>
            <div>
                <label>Ends at (countdown)</label>
                <input class="form-control" type="datetime-local" name="ends_at" value="{{ old('ends_at', $coupon->ends_at?->format('Y-m-d\TH:i')) }}">
            </div>
        </div>
        <div>
            <label>Usage limit (optional)</label>
            <input class="form-control" type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}">
        </div>
        <label><input type="checkbox" name="is_flash_sale" value="1" @checked(old('is_flash_sale', $coupon->is_flash_sale))> Flash sale (homepage spotlight)</label>
        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))> Active</label>

        <button type="submit" class="btn btn-primary">Save coupon</button>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline">Cancel</a>
    </form>

    <script>
        (function () {
            var scope = document.getElementById('coupon-scope');
            var pkg = document.getElementById('coupon-package-wrap');
            var cat = document.getElementById('coupon-category-wrap');
            var dtype = document.getElementById('coupon-discount-type');
            var maxWrap = document.getElementById('coupon-max-discount-wrap');

            function refresh() {
                var s = scope ? scope.value : 'all';
                if (pkg) pkg.style.display = s === 'package' ? 'block' : 'none';
                if (cat) cat.style.display = s === 'category' ? 'block' : 'none';
                if (maxWrap && dtype) maxWrap.style.display = dtype.value === 'percent' ? 'block' : 'none';
            }
            if (scope) scope.addEventListener('change', refresh);
            if (dtype) dtype.addEventListener('change', refresh);
            refresh();
        })();
    </script>
@endsection