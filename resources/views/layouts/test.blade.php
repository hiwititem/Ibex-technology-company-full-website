@extends('layouts.admin')

@yield('style')

@section('content')
<div class="container my-4">
    <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-light shadow-sm">
        @csrf
        
        <div class="mb-3">
            <label class="form-label fw-bold">Title:</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Description:</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Image:</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Category:</label>
            <select name="category" class="form-select">
                <option value="technology">Technology</option>
                <option value="SaSS">SaSS</option>
                <option value="Visits">Visits</option>
                <option value="PR">PR</option>
            </select>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('blog.index') }}" class="btn btn-secondary">Close</a>
        </div>
    </form>

    {{-- Blog List with Edit & Delete --}}
    
@endsection
