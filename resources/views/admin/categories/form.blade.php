@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Create Category')

@section('content')
    <h1>{{ $category->exists ? 'Edit' : 'Create' }} Category</h1>
    <form method="post" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;max-width:640px;">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <input type="hidden" name="is_active" value="0">
        <div class="form-group" style="margin-bottom:0.75rem;">
            <label>Name</label>
            <input class="form-control" style="width:100%;" name="name" value="{{ old('name', $category->name) }}" required>
        </div>
        <div class="form-group" style="margin-bottom:0.75rem;">
            <label>Slug (optional)</label>
            <input class="form-control" style="width:100%;" name="slug" value="{{ old('slug', $category->slug) }}">
        </div>
        <div class="form-group" style="margin-bottom:0.75rem;">
            <label>Description</label>
            <textarea class="form-control" style="width:100%;" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="form-group" style="margin-bottom:0.75rem;">
            <label>Image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <div class="form-group" style="margin-bottom:0.75rem;">
            <label>Sort order</label>
            <input class="form-control" style="width:100%;" type="number" min="0" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
        </div>
        <label style="display:flex;gap:0.4rem;align-items:center;margin-bottom:1rem;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Active
        </label>
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
@endsection