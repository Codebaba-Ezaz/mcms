@extends('layouts.app')

@section('content')

<h4>Edit Blog</h4>
<hr>

<form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Blog Title</label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $blog->title) }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea name="content" id="content" rows="6"
                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $blog->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Current Feature Image</label><br>
        <img src="{{ asset('storage/' . $blog->feature_image) }}" alt="Feature Image" width="200" class="mb-2">
    </div>

    <div class="mb-3">
        <label for="feature_image" class="form-label">Change Feature Image (optional)</label>
        <input type="file" name="feature_image" id="feature_image"
               class="form-control @error('feature_image') is-invalid @enderror">
        @error('feature_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-warning">Update Blog</button>
    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Cancel</a>
</form>

@endsection
