@extends('layouts.admin')

@yield('style')

@section('content')
<div class="container my-4">
    <form action="{{ route('portfolio.store') }}" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-light shadow-sm">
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
                <option value="Website">Website</option>
                <option value="System">System</option>
                <option value="App">App</option>
                
            </select>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Close</a>
        </div>
    </form>

    {{-- Blog List with Edit & Delete --}}
    <div class="mt-5">
        <h4 class="fw-bold mb-3">portfolio Posts</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                     @foreach($portfolios as $item)
        <tr>
            <td>{{ $item->title }}</td>
            <td>{{ $item->category }}</td>
            <td><img src="{{ asset('storage/'.$item->image) }}" width="100"></td>
            <td>{{ $item->link }}</td>
            <td>
                <a href="{{ route('admin.portfolios.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('admin.portfolios.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete this item?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
