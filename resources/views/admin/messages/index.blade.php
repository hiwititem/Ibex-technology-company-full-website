@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><h3>Messages</h3></div>
            <div class="card-body">
                <table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>phone </th>
            <th>Subject</th>
            
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        @foreach($messages as $message)
        <tr>
            <td>{{ $message->name }}</td>
            <td>{{ $message->email }}</td>
            <td>{{ $message->phone }}</td>
            <td>{{ $message->subject }}</td>
            <td>{{ $message->message }}</td>
        </tr>
        @endforeach
    </tbody>
</table>


                
            </div>
        </div>
    </div>
</div>
@endsection
