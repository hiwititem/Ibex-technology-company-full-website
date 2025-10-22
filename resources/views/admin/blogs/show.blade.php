@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>{{ $blog->title }}</h2>
    <img src="{{ asset('storage/' . $blog->image) }}" 
         alt="{{ $blog->title }}" 
         style="max-width:300px; height:auto;" 
         class="mb-3">

    <p>{{ $blog->description }}</p>

    <p><strong>Category:</strong> {{ $blog->category }}</p>

    <a href="{{ route('blog.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
