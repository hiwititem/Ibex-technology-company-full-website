@extends('layouts.admin')

@section('content')
<div class="main-content">
                    <div class="container-fluid">
               @extends('layouts.admin')

@section('content')
@include('admin.blogs._table', ['blogs' => $blogs])

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Blog List</h3>
                <a href="{{ route('blog.create') }}" class="btn btn-primary btn-sm">Add Blog</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="data_table" class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Id</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($blogs as $blog)
                            <tr>
                                <td>{{ $blog->id }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $blog->image) }}" 
                                         alt="{{ $blog->title }}" 
                                         class="table-user-thumb" 
                                         style="width:60px; height:60px; object-fit:cover;">
                                </td>
                                <td>{{ $blog->title }}</td>
                                <td>{{ Str::limit($blog->description, 50) }}</td>
                                <td class="text-center">
                                    <div class="table-actions">
                                        <a href="{{ route('blog.show', $blog->id) }}" class="text-info"><i class="ik ik-eye"></i></a>
                                        <a href="{{ route('blog.edit', $blog->id) }}" class="text-warning"><i class="ik ik-edit-2"></i></a>
                                        <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" 
                                                    class="btn btn-link p-0 text-danger">
                                                <i class="ik ik-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($blogs->isEmpty())
                    <p class="text-center text-muted mt-3">No blogs found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
        

                        





                  

            