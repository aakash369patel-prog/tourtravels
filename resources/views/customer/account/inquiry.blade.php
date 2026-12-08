@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width:720px;">
            <a href="{{ route('account.dashboard') }}#enquiries" class="link-arrow">Back to enquiries</a>
            <h1 style="margin-top:0.75rem;">Enquiry #{{ $inquiry->id }}</h1>
            <p>@include('partials.inquiry-status-badge', ['status' => $inquiry->status])</p>

            <div class="booking-panel" style="margin-top:1rem;">
                <p><strong>Type:</strong>
                    @if ($inquiry->inquiry_type === 'trip_wizard') Custom trip (hotel wizard)
                    @elseif ($inquiry->inquiry_type === 'train') Train booking
                    @elseif ($inquiry->inquiry_type === 'transfer') Transfer
                    @else Tour package
                    @endif
                </p>
                @if ($inquiry->tourPackage)
                    <p><strong>Package:</strong> <a href="{{ route('packages.show', $inquiry->tourPackage->slug) }}">{{ $inquiry->tourPackage->title }}</a></p>
                @endif
                @if ($inquiry->inquiry_type === 'train')
                    <p><strong>Route:</strong> {{ $inquiry->from_station }} → {{ $inquiry->to_station }}</p>
                @endif
                <p><strong>Submitted:</strong> {{ $inquiry->created_at?->format('d M Y, h:i A') }}</p>
                @if ($inquiry->travel_date)
                    <p><strong>Travel date:</strong> {{ $inquiry->travel_date->format('d M Y') }}</p>
                @endif
                <p><strong>Travelers:</strong> {{ $inquiry->travelers_count }}</p>
                @if ($inquiry->message)
                    <p><strong>Message</strong></p>
                    <p>{!! nl2br(e($inquiry->message)) !!}</p>
                @endif
            </div>
        </div>
    </section>
@endsection