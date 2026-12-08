@extends('layouts.admin')

@section('title', 'Booking Inquiries')

@section('content')
    <h1>Booking Inquiries</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>Name</th>
                <th>Package / Route</th>
                <th>Contact</th>
                <th>Travel Date</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inquiries as $inquiry)
                <tr>
                    <td>
                        @if ($inquiry->inquiry_type === 'trip_wizard')
                            Custom trip
                        @elseif ($inquiry->inquiry_type === 'transfer')
                            Transfer
                        @elseif ($inquiry->inquiry_type === 'train')
                            Train
                        @else
                            Tour
                        @endif
                        @if ($inquiry->channel === 'agent')
                            <br><span class="meta" style="color:#0d9488;">B2B agent</span>
                        @endif
                    </td>
                    <td>{{ $inquiry->name }}</td>
                    <td>
                        @if ($inquiry->inquiry_type === 'trip_wizard')
                            {{ $inquiry->from_station ?? 'Custom itinerary' }}
                            <br><span class="meta">{{ $inquiry->hotel_star }}★ hotel
                                @if ($inquiry->quoted_fare) · Est. ₹{{ number_format((float) $inquiry->quoted_fare, 0) }} @endif
                            </span>
                        @elseif ($inquiry->inquiry_type === 'train' || $inquiry->inquiry_type === 'transfer')
                            {{ $inquiry->from_station }} → {{ $inquiry->to_station }}
                            @if ($inquiry->inquiry_type === 'train' && $inquiry->train_class)
                                <br><span class="meta">{{ $inquiry->train_class }}</span>
                            @endif
                            @if ($inquiry->inquiry_type === 'transfer')
                                <br><span class="meta">@if ($inquiry->vehicle_type){{ \App\Support\TransferSettings::vehicleLabel($inquiry->vehicle_type) }}
                                    · {{ $inquiry->transfer_trip_type === 'round_trip' ? 'Round trip' : 'One way' }}
                                    @if ($inquiry->quoted_fare) · ₹{{ number_format((float) $inquiry->quoted_fare, 0) }} @endif
                                @endif</span>
                            @endif
                        @else
                            {{ $inquiry->tourPackage?->title ?? '-' }}
                        @endif
                    </td>
                    <td>
                        {{ $inquiry->email }}<br>{{ $inquiry->phone }}
                        @if ($inquiry->coupon_code)
                            <br><span class="meta">Promo: {{ $inquiry->coupon_code }}@if ($inquiry->coupon_discount) (−₹{{ number_format((float) $inquiry->coupon_discount, 0) }})@endif</span>
                        @endif
                    </td>
                    <td>{{ $inquiry->travel_date?->format('d M Y') ?? '-' }}</td>
                    <td>{{ $inquiry->status }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}" style="display:flex;gap:0.35rem;align-items:center;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-control">
                                @foreach (['new', 'contacted', 'quoted', 'booked', 'closed'] as $status)
                                    <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary" type="submit">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $inquiries->links() }}
@endsection