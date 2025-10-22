@extends('layouts.admin')

@yield('style')

@section('content')
 <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add New Portfolio Item</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Title:</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Category:</label>
                    <select name="category" class="form-select" required>
                        <option value="website">Website</option>
                        <option value="app"> App</option>
                        <option value="system">System</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Image:</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Link (optional):</label>
                    <input type="url" name="link" class="form-control" placeholder="https://example.com">
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success">Save</button>
                    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Close</a>
                </div>
            </form>
        </div>
    </div>
@endsection
