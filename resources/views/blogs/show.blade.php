@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-8">

        <h3>{{ $blog->title }}</h3>
        <p class="text-muted">
            Category: <strong>{{ $blog->category->name }}</strong> &nbsp;|&nbsp;
            Status:
            @if($blog->status == 1)
                <span class="badge bg-success">Published</span>
            @else
                <span class="badge bg-secondary">Unpublished</span>
            @endif
        </p>

        <img src="{{ asset('storage/' . $blog->feature_image) }}" alt="Feature Image"
             class="img-fluid mb-3" style="max-height: 400px;">

        <p>{{ $blog->content }}</p>

        <a href="{{ route('blogs.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
        <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>

    </div>
</div>

@endsection
