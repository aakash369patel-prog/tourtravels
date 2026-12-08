@extends('layouts.admin')

@section('title', 'B2B Agents')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
        <div>
            <h1 style="margin:0;">B2B agents</h1>
            <p class="meta">Local travel partners — separate login at /agent/login</p>
        </div>
        <a href="{{ route('admin.agents.create') }}" class="btn btn-primary">Add agent</a>
    </div>

    <table class="table" style="width:100%;margin-top:1rem;background:#fff;">
        <thead>
            <tr>
                <th>Agency</th>
                <th>Contact</th>
                <th>Code</th>
                <th>Commission</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($agents as $agent)
                <tr>
                    <td><strong>{{ $agent->agency_name }}</strong><br><span class="meta">{{ $agent->name }}</span></td>
                    <td>{{ $agent->email }}<br>{{ $agent->phone }}</td>
                    <td><code>{{ $agent->agent_code }}</code></td>
                    <td>{{ $agent->commission_percent !== null ? number_format((float) $agent->commission_percent, 1).'%' : 'Default' }}</td>
                    <td>{{ $agent->agent_is_active ? 'Active' : 'Inactive' }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-outline">Edit</a>
                        <form method="post" action="{{ route('admin.agents.destroy', $agent) }}" style="display:inline;" onsubmit="return confirm('Delete this agent account?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No agents yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $agents->links() }}
@endsection