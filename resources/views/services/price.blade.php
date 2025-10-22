@extends('layouts.app')

@section('content')
<style>
/* Hover effect for sidebar items */
.sidebar-item a:hover {
    color: #ffffff;
    background-color: #f0f0f0;
    border-radius: 4px;
    display: block;
    padding: 5px 10px;
    text-decoration: none;
}

/* Keep active page highlighted */
.list-group-item.active {
    background-color: #2C3681 !important;
    color: white !important;
}
</style>

<div class="container-fluid" style="background-color:white; min-height:100vh; padding:50px 0;">
    <div class="container">
        <!-- Top Navigation / Breadcrumb -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ url('/') }}" class="text-primary" style="text-decoration:none; font-weight:500;">Home</a>
            <span class="mx-2">|</span>
            <span class="text-secondary">Pricing</span>
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <ul class="list-group">
                    <li class="list-group-item">
                        <a href="{{ route('services.ibexcard') }}">IBEX iCard</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.mobile') }}">Mobile App Development</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.system') }}">System Development</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.website') }}">Website Development</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.elearning') }}">E-Learning</a>
                    </li>
                    <li class="list-group-item active">
                        Price
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Top Image -->
                <div class="text-center mb-4">
                    <img src="{{ asset('images/3d714aaa-1a8e-42f6-9e7b-c08341865c93.png') }}" alt="Pricing" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 class="text-primary mb-4" style="font-weight:900; font-size:2.5rem;">Our Pricing</h2>

                <!-- Pricing Card -->
                <div class="card" style="max-width:400px; margin:auto; border:none; box-shadow:0 2px 8px #2C3681;">
                    <div class="card-body text-center">
                        <span class="badge bg-light text-dark mb-2" style="font-size:14px;">BASIC</span>
                        <h3 class="text-primary" style="font-weight:700;">$999 <small style="text-decoration:line-through; color:gray;">1500</small> / 1 year</h3>
                        <p>Basic iCard Subscription</p>
                        <a href="#" class="btn btn-primary" style="background-color:#2C3681; border:none;">Get Start</a>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>
@endsection
