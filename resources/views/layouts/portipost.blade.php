@extends('layouts.admin')

@section('content')
<div class="container my-4">

    {{-- Portfolio Create Form --}}
   

    {{-- Portfolio List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Portfolio Items</h5>
            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm">Add New</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Link</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($portfolios as $portfolio)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $portfolio->title }}</td>
                            <td>{{ ucfirst($portfolio->category) }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$portfolio->image) }}" alt="{{ $portfolio->title }}" class="img-fluid rounded" style="max-width:80px;">
                            </td>
                            <td>
                                @if($portfolio->link)
                                    <a href="{{ $portfolio->link }}" target="_blank">{{ $portfolio->link }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}" method="POST" onsubmit="return confirm('Delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No portfolio items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
