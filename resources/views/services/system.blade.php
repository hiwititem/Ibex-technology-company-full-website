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
                    <li class="list-group-item">
                        <a href="{{ route('services.ibexcard') }}">IBEX iCard</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.mobile') }}">Mobile App Development</a>
                    </li>
                    <li class="list-group-item active">
                        System Development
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
                    <img src="{{ asset('img/system-01_1729771529.jpg') }}" alt="System Development" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 class="text-primary mb-4" style="font-weight:900; font-size:2.5rem;">System Development</h2>

                <!-- Description -->
                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Our expert team specializes in creating robust, scalable, and efficient systems tailored to meet your unique business needs.
                </p>

                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Partner with us to transform your business processes through innovative system development.
                </p>

                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Contact us today to learn more about how we can help you achieve your objectives!
                </p>

            </div>
        </div>
    </div>
</div>


@endsection
