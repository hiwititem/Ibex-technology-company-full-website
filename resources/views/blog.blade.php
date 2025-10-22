  @extends('layouts.admin')

@yield('style')

@section('content') 
   <div class="mt-5">
        <h4 class="fw-bold mb-3">Blog Posts</h4>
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
                    @foreach ($blogs as $blog)
                        <tr>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->category }}</td>
                            <td>{{ Str::limit($blog->description, 50) }}</td>
                            <td><<img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('images/default.png') }}" 
     alt="{{ $blog->title }}" width="80">

</td>
                            <td class="text-center">
                                <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                
                                <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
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