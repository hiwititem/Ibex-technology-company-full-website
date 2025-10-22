@extends('layouts.admin')

@section('content')
<div class="container my-4">
    <div class="card">
        <div class="card-header">
            <h3>Message Details</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Name:</strong>
                <p>{{ $message->name }}</p>
            </div>
            <div class="mb-3">
                <strong>Email:</strong>
                <p>{{ $message->email }}</p>
            </div>
            <div class="mb-3">
                <strong>phone:</strong>
                <p>{{ $message->phone }}</p>
            </div>
            
            <div class="mb-3">
                <strong>Subject:</strong>
                <p>{{ $message->subject }}</p>
            </div>
            <div class="mb-3">
                <strong>Message:</strong>
                <p>{{ $message->message }}</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-primary">Back to Messages</a>
        </div>
    </div>
</div>
@endsection
