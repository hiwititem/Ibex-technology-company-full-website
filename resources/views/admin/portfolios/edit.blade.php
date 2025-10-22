@extends('layouts.admin')

@section('content')
<div class="container my-4">
    <h3>Edit Portfolio</h3>


    <form action="{{ route('admin.portfolio.update', $portfolio->id)
 }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $portfolio->title }}" required>
        </div>

        {{-- Link --}}
        <div class="mb-3">
            <label>Project Link</label>
            <input type="text" name="link" class="form-control" value="{{ $portfolio->link }}" required>
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            @if($portfolio->image)
                <img src="{{ asset('storage/' . $portfolio->image) }}" width="100" class="mt-2">
            @endif
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-select">
                <option value="website" {{ $portfolio->category == 'website' ? 'selected' : '' }}>Website</option>
                <option value="app" {{ $portfolio->category == 'app' ? 'selected' : '' }}>App</option>
                <option value="system" {{ $portfolio->category == 'system' ? 'selected' : '' }}>System</option>
            </select>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
