@extends('layouts.admin')

@section('title', $agent->exists ? 'Edit agent' : 'New agent')

@section('content')
    <h1>{{ $agent->exists ? 'Edit B2B agent' : 'New B2B agent' }}</h1>
    <form method="post" action="{{ $agent->exists ? route('admin.agents.update', $agent) : route('admin.agents.store') }}" style="display:grid;gap:0.75rem;max-width:720px;">
        @csrf
        @if ($agent->exists)
            @method('PUT')
        @endif

        <div style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;display:grid;gap:0.65rem;">
            <div>
                <label>Agency name</label>
                <input class="form-control" name="agency_name" value="{{ old('agency_name', $agent->agency_name) }}" required>
            </div>
            <div>
                <label>Contact person</label>
                <input class="form-control" name="name" value="{{ old('name', $agent->name) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label>Email (login)</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email', $agent->email) }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input class="form-control" name="phone" value="{{ old('phone', $agent->phone) }}">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label>Agent code</label>
                    <input class="form-control" name="agent_code" value="{{ old('agent_code', $agent->agent_code) }}" placeholder="Auto-generated if empty">
                </div>
                <div>
                    <label>Commission % (of net)</label>
                    <input class="form-control" type="number" step="0.01" min="0" max="100" name="commission_percent" value="{{ old('commission_percent', $agent->commission_percent) }}" placeholder="Site default">
                </div>
            </div>
            <div>
                <label>{{ $agent->exists ? 'New password (optional)' : 'Password' }}</label>
                <input class="form-control" type="password" name="password" @if (! $agent->exists) required @endif>
                @if ($agent->exists)
                    <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm password" style="margin-top:0.35rem;">
                @else
                    <input class="form-control" type="password" name="password_confirmation" required style="margin-top:0.35rem;">
                @endif
            </div>
            <label><input type="checkbox" name="agent_is_active" value="1" @checked(old('agent_is_active', $agent->agent_is_active ?? true))> Active (can log in)</label>
        </div>

        <details style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;">
            <summary style="cursor:pointer;font-weight:600;">Per-package net unit overrides (optional)</summary>
            <p class="meta">Leave blank to use package B2B % or site default discount off retail.</p>
            <div style="display:grid;gap:0.35rem;max-height:320px;overflow:auto;margin-top:0.5rem;">
                @foreach ($packages->take(40) as $pkg)
                    <div style="display:grid;grid-template-columns:1fr 120px;gap:0.5rem;align-items:center;">
                        <span style="font-size:0.85rem;">{{ $pkg->title }}</span>
                        <input class="form-control" type="number" step="0.01" min="0" name="net_rates[{{ $pkg->id }}]" value="{{ old('net_rates.'.$pkg->id, $overrides[$pkg->id] ?? '') }}" placeholder="Net ₹">
                    </div>
                @endforeach
            </div>
        </details>

        <button type="submit" class="btn btn-primary">Save agent</button>
        <a href="{{ route('admin.agents.index') }}" class="btn btn-outline">Cancel</a>
    </form>
@endsection