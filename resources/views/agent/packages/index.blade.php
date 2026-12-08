@extends('layouts.agent')

@section('title', 'Net rates')

@section('content')
    <h1>Net rates</h1>
    <p class="meta">Retail = public site price. Net = your buy rate. Commission shown at {{ number_format(\App\Support\AgentNetPricing::commissionPercent($agent), 1) }}% of estimated net booking (2 adults example).</p>

    <form method="get" style="display:flex;flex-wrap:wrap;gap:0.5rem;margin:1rem 0;">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search packages" style="max-width:220px;">
        <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <table class="table account-table" style="background:#fff;">
        <thead>
            <tr>
                <th>Package</th>
                <th>Retail / unit</th>
                <th>Net / unit</th>
                <th>You save / unit</th>
                <th>Est. commission (2 pax)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($packages as $package)
                @php
                    $sample = \App\Support\AgentNetPricing::quote($agent, $package, 2, 0);
                @endphp
                <tr>
                    <td>
                        <strong>{{ $package->title }}</strong><br>
                        <span class="meta">{{ $package->category?->name }} · {{ $package->duration_label }}</span>
                    </td>
                    <td>₹{{ number_format($package->agent_retail_unit, 0) }}</td>
                    <td>₹{{ number_format($package->agent_net_unit, 0) }}</td>
                    <td>₹{{ number_format($package->agent_retail_unit - $package->agent_net_unit, 0) }}</td>
                    <td>₹{{ number_format($sample['commission_amount'], 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $packages->links() }}
@endsection