@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <div class="stats">
        <div class="stat-card"><strong>Packages</strong><div style="font-size:1.6rem;">{{ $packageCount }}</div></div>
        <div class="stat-card"><strong>Categories</strong><div style="font-size:1.6rem;">{{ $categoryCount }}</div></div>
        <div class="stat-card"><strong>Inquiries</strong><div style="font-size:1.6rem;">{{ $inquiryCount }}</div></div>
        <div class="stat-card"><strong>Pending reviews</strong><div style="font-size:1.6rem;"><a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}">{{ $pendingReviews }}</a></div></div>
    </div>

    <h2>Latest Inquiries</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Package</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($newInquiries as $inq)
                <tr>
                    <td>{{ $inq->name }}</td>
                    <td>{{ $inq->tourPackage?->title ?? '-' }}</td>
                    <td>{{ $inq->phone }}</td>
                    <td>{{ $inq->status }}</td>
                    <td>{{ $inq->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No inquiries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection