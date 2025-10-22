@extends('layouts.admin')

@section('content')
<h1>Portfolio Items</h1>
<a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">Add New</a>

<table class="table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Image</th>
            <th>Link</th>
            <th>Actions</th>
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
@endsection
