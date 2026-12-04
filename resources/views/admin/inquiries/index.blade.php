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
                    <td>{{ $inquiry->inquiry_type === 'train' ? 'Train' : 'Tour' }}</td>
                    <td>{{ $inquiry->name }}</td>
                    <td>
                        @if ($inquiry->inquiry_type === 'train')
                            {{ $inquiry->from_station }} → {{ $inquiry->to_station }}
                            @if ($inquiry->train_class)
                                <br><span class="meta">{{ $inquiry->train_class }}</span>
                            @endif
                        @else
                            {{ $inquiry->tourPackage?->title ?? '-' }}
                        @endif
                    </td>
                    <td>{{ $inquiry->email }}<br>{{ $inquiry->phone }}</td>
                    <td>{{ $inquiry->travel_date?->format('d M Y') ?? '-' }}</td>
                    <td>{{ $inquiry->status }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}" style="display:flex;gap:0.35rem;align-items:center;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-control">
                                <option value="new" @selected($inquiry->status === 'new')>new</option>
                                <option value="contacted" @selected($inquiry->status === 'contacted')>contacted</option>
                                <option value="closed" @selected($inquiry->status === 'closed')>closed</option>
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