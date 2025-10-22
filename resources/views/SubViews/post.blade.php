@extends('layouts.admin')

 @yield('style')
@section('content')

              <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" required></textarea>

    <label>Image:</label>
    <input type="file" name="image" required>
<br>
    <label>Category:</label>
    <select name="category">
        <option value="technology">Technology</option>
        <option value="SaSS">SaSS</option>
        <option value="Visits">Visits</option>
        <option value="PR">PR</option>
    </select>
<br><br>
    <button type="submit">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <a href="{{url('layouts/edit')}}" class="btn btn-primary">Edit</a>
                        <button type="button" class="btn btn-danger list-delete">Delete</button>
</form>
@endsection
 @yield('script')
