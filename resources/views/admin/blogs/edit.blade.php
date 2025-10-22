@extends('layouts.admin')

@section('content')
<div class="container my-4">
    <h3>Edit Blog</h3>

    <form action="{{ route('blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $blog->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" width="100" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-select">
                <option value="technology" {{ $blog->category == 'technology' ? 'selected' : '' }}>Technology</option>
                <option value="SaSS" {{ $blog->category == 'SaSS' ? 'selected' : '' }}>SaSS</option>
                <option value="Visits" {{ $blog->category == 'Visits' ? 'selected' : '' }}>Visits</option>
                <option value="PR" {{ $blog->category == 'PR' ? 'selected' : '' }}>PR</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('blog.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
