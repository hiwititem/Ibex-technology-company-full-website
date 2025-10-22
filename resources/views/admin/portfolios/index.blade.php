@extends('layouts.admin')

@section('content')
<div class="container my-4">

    {{-- Portfolio Create Form --}}
    

    {{-- Portfolio List --}}
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Portfolio Items</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Link</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($portfolios as $portfolio)
                        <tr>
                            <td>{{ $portfolio->title }}</td>
                            <td>{{ ucfirst($portfolio->category) }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$portfolio->image) }}" alt="{{ $portfolio->title }}" width="80">
                            </td>
                            <td>
                                @if($portfolio->link)
                                    <a href="{{ $portfolio->link }}" target="_blank">{{ $portfolio->link }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($portfolios->isEmpty())
                <p class="text-center text-muted mt-3">No portfolio items found.</p>
            @endif
        </div>
    </div>

</div>
@endsection
