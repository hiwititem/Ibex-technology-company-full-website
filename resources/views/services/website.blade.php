@extends('layouts.app')

@section('content')
<style>
/* Hover effect for sidebar items */
.sidebar-item a:hover {
    color: #ffffff;
    background-color: #2C3681;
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
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.system') }}">System Development</a>
                    </li>
                    <li class="list-group-item active">
                        Website Development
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
                    <img src="{{ asset('img/website_1729771289.jpg') }}" alt="Website Development" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 style="color:#2C3681; " class="text-primary mb-4" style="font-weight:900; font-size:2.5rem;">Website Development</h2>

                <!-- Description -->
                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    With a dedicated team of experienced developers and designers, we prioritize quality, innovation, and customer satisfaction. Our collaborative approach ensures that we understand your vision and deliver a product that exceeds your expectations.
                </p>

                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Whether you're launching a new site or revamping an existing one, we're here to help you succeed in the digital landscape.
                </p>

               
            </div>
        </div>
    </div>
</div>
@endsection
