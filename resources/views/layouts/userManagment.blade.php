@extends('layouts.admin')

@yield('style')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><h3>User Table</h3></div>
            <div class="card-body">
                <div class="table-responsive">
    <table id="data_table" class="table table-bordered">
        ...
    

                
                    <thead>
    <tr>
        <th>ID</th>      <!-- 1 -->
        <th>Name</th>    <!-- 2 -->
        <th>Email</th>   <!-- 3 -->
        <th>Status</th>  <!-- 4 -->
        <th>Actions</th> <!-- 5 -->
    </tr>
</thead>

<tbody>
@foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>   <!-- MISSING in your code -->
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td></td>
        <td> ... actions ... </td>
        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" style="border:1px solid red; padding:5px; background:white;">
        Delete
    </button>
</form>

    </tr>
@endforeach
</tbody>
</table>
</div>

                    
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#data_table').DataTable({
        columnDefs: [
            { orderable: false, targets: 'nosort' }
        ]
    });
});
</script>



@endsection