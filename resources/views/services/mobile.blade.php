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
            <span class="text-secondary">Service Detail</span>
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <ul class="list-group">
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.ibexcard') }}">IBEX iCard</a>
                    </li>
   
                    <li class="list-group-item active"style="background-color:#1F2E8C; color:white; border:none;">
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
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.price') }}">Price</a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Top Image -->
                <div class="text-center mb-4">
                    <img src="{{ asset('images/mobile.jpg') }}" alt="Mobile App Development" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 class="text-primary mb-4" style="font-weight:900; font-size:2.5rem;">Mobile Application Development</h2>

                <!-- Overview -->
                <p style="color:#2C3681; font-size:16px; text-align:justify;"> We build intuitive, user-friendly apps tailored to your business needs. Our solutions feature responsive designs, secure transactions, real-time monitoring, process automation, and data-driven insights to enhance customer engagement, streamline operations, and improve efficiency.</p>

                
            </div>
        </div>
    </div>
</div>
@endsection
