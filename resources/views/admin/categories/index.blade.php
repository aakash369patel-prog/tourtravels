@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="section-head">
        <h1 style="margin:0;">Categories</h1>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Add Category</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Active</th>
                <th>Sort</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->is_active ? 'Yes' : 'No' }}</td>
                    <td>{{ $category->sort_order }}</td>
                    <td style="display:flex;gap:0.4rem;">
                        <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:none;background:none;color:#b91c1c;cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
@endsection