@extends('layouts.admin')

@section('title', 'Tour Packages')

@section('content')
    <div class="section-head">
        <h1 style="margin:0;">Tour Packages</h1>
        <a class="btn btn-primary" href="{{ route('admin.packages.create') }}">Add Package</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Price</th>
                <th>Featured</th>
                <th>Active</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($packages as $package)
                <tr>
                    <td>{{ $package->title }}</td>
                    <td>{{ $package->category->name }}</td>
                    <td>₹{{ number_format($package->price_discounted, 0) }}</td>
                    <td>{{ $package->is_featured ? 'Yes' : 'No' }}</td>
                    <td>{{ $package->is_active ? 'Yes' : 'No' }}</td>
                    <td style="display:flex;gap:0.4rem;">
                        <a href="{{ route('admin.packages.edit', $package) }}">Edit</a>
                        <form method="post" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Delete package?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:none;background:none;color:#b91c1c;cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $packages->links() }}
@endsection