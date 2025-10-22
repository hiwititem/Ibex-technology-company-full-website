@extends('layouts.admin')

@yield('style')

@section('content')
<form action="{{ route('users.store') }}" method="POST" class="forms-sample">
    @csrf

    <!-- Name -->
    <div class="form-group">
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="name">Name</label>
        <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name">
    </div>

    <!-- Email -->
    <div class="form-group">
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="email">Email address</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email">
    </div>

    <!-- Password -->
    <div class="form-group">
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="password">Password</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Enter password">
    </div>

    <!-- Status -->
    <div class="form-group">
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <label for="status">Status</label>
        <select name="status" class="form-control" id="status">
            <option value="active">Active</option>
            <option value="block">Block</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary mr-2">Submit</button>
    <button type="reset" class="btn btn-light">Cancel</button>
</form>




@endsection