@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
        <div>
            <h1 style="margin:0;">Coupons & seasonal offers</h1>
            <p class="meta">Promo codes, flash sales, and banner-linked campaigns.</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">Add coupon</a>
    </div>

    <table class="table" style="width:100%;margin-top:1rem;background:#fff;">
        <thead>
            <tr>
                <th>Code</th>
                <th>Title</th>
                <th>Discount</th>
                <th>Scope</th>
                <th>Valid</th>
                <th>Used</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($coupons as $coupon)
                <tr>
                    <td><code>{{ $coupon->code }}</code>@if ($coupon->is_flash_sale) <span class="badge" style="background:#f59e0b;">Flash</span> @endif</td>
                    <td>{{ $coupon->title }}</td>
                    <td>
                        @if ($coupon->discount_type === 'percent')
                            {{ rtrim(rtrim(number_format((float) $coupon->discount_value, 2), '0'), '.') }}%
                            @if ($coupon->max_discount_amount)
                                <span class="meta">max ₹{{ number_format((float) $coupon->max_discount_amount, 0) }}</span>
                            @endif
                        @else
                            ₹{{ number_format((float) $coupon->discount_value, 0) }}
                        @endif
                    </td>
                    <td class="meta">
                        @if ($coupon->scope === 'package')
                            {{ $coupon->tourPackage?->title ?? 'Package' }}
                        @elseif ($coupon->scope === 'category')
                            {{ $coupon->category?->name ?? 'Category' }}
                        @else
                            All packages
                        @endif
                    </td>
                    <td class="meta" style="font-size:0.85rem;">
                        @if ($coupon->starts_at) from {{ $coupon->starts_at->format('d M Y') }} @endif
                        @if ($coupon->ends_at) until {{ $coupon->ends_at->format('d M Y H:i') }} @endif
                        @if (! $coupon->starts_at && ! $coupon->ends_at) Open @endif
                    </td>
                    <td>{{ $coupon->times_used }}@if ($coupon->usage_limit) / {{ $coupon->usage_limit }} @endif</td>
                    <td>{{ $coupon->is_active && $coupon->isCurrentlyValid() ? 'Live' : 'Inactive' }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline">Edit</a>
                        <form method="post" action="{{ route('admin.coupons.destroy', $coupon) }}" style="display:inline;" onsubmit="return confirm('Delete this coupon?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No coupons yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $coupons->links() }}
@endsection