@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>All Blogs</h4>
    <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-sm">+ Add Blog</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($blogs as $blog)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $blog->title }}</td>
            <td>{{ $blog->category->name }}</td>
            <td>
                @if($blog->status == 1)
                    <span class="badge bg-success">Published</span>
                @else
                    <span class="badge bg-secondary">Unpublished</span>
                @endif
            </td>
            <td>
                <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('blogs.toggleStatus', $blog->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    @if($blog->status == 1)
                        <button type="submit" class="btn btn-secondary btn-sm">Unpublish</button>
                    @else
                        <button type="submit" class="btn btn-success btn-sm">Publish</button>
                    @endif
                </form>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No blogs found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
