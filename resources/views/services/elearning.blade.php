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
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.system') }}">System Development</a>
                    </li>
                    <li class="list-group-item sidebar-item">
                        <a href="{{ route('services.website') }}">Website Development</a>
                    </li>
                    <li class="list-group-item active">
                        E-Learning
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
                    <img src="{{ asset('images/elearning.png') }}" alt="E-Learning" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 class="text-primary mb-4" style="font-weight:900; font-size:2.5rem;">E-Learning</h2>

                <!-- Description -->
                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    E-learning system: automate the existing manual system and store valuable data/information for easy access and manipulation, that help employees, students, and others access specific training and knowledge.
                </p>

                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    E-learning system: highly compatible with the learning and training approaches of different work industries and provides online content that can be accessed by learners anywhere, anytime, and at any age.
                </p>

                
            </div>
        </div>
    </div>
</div>
@endsection
