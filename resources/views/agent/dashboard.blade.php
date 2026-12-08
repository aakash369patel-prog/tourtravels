@extends('layouts.agent')

@section('title', 'Dashboard')

@section('content')
    <h1>Agent dashboard</h1>
    <p class="meta">Code: <strong>{{ $agent->agent_code }}</strong> · Commission: {{ number_format(\App\Support\AgentNetPricing::commissionPercent($agent), 1) }}% of net value</p>

    <div class="agent-stat-grid" style="margin:1rem 0;">
        <div class="agent-stat-card"><span>Total enquiries</span><strong>{{ $stats['total'] }}</strong></div>
        <div class="agent-stat-card"><span>Open</span><strong>{{ $stats['open'] }}</strong></div>
        <div class="agent-stat-card"><span>Booked</span><strong>{{ $stats['booked'] }}</strong></div>
        <div class="agent-stat-card"><span>Commission pipeline</span><strong>₹{{ number_format($stats['commission_pipeline'], 0) }}</strong></div>
        <div class="agent-stat-card"><span>Commission (booked)</span><strong>₹{{ number_format($stats['commission_booked'], 0) }}</strong></div>
    </div>

    <p><a href="{{ route('agent.bulk.create') }}" class="btn btn-primary">New bulk enquiry</a>
        <a href="{{ route('agent.packages.index') }}" class="btn btn-outline">View net rates</a></p>

    <h2 style="margin-top:1.5rem;">Recent B2B enquiries</h2>
    <table class="table account-table" style="background:#fff;margin-top:0.5rem;">
        <thead>
            <tr>
                <th>#</th>
                <th>Guest / package</th>
                <th>Net / commission</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inquiries as $inquiry)
                <tr>
                    <td>{{ $inquiry->id }}@if ($inquiry->agent_batch_id)<br><span class="meta">Batch</span>@endif</td>
                    <td>
                        {{ $inquiry->name }}<br>
                        <span class="meta">{{ $inquiry->tourPackage?->title }}</span>
                    </td>
                    <td>
                        @if ($inquiry->estimated_net_total)
                            Net ₹{{ number_format((float) $inquiry->estimated_net_total, 0) }}<br>
                            <span class="meta">Comm. ₹{{ number_format((float) $inquiry->estimated_commission, 0) }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td>@include('partials.inquiry-status-badge', ['status' => $inquiry->status])</td>
                    <td class="meta">{{ $inquiry->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No enquiries yet. Submit a bulk enquiry for your clients.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection