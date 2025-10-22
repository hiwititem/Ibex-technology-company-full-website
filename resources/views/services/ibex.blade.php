
@extends('layouts.app')
@section('content')
<style>
/* Oval home button (top-right) */
    .home-oval {
        background-color: #1F2E8C;
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 14px;
        text-decoration: none;
        transition: 0.3s;
    }
    .home-oval:hover {
        background-color: #3A4DC4; /* lighter blue hover */
        color: #fff;
    }



    /* Hover effect for sidebar items */
    .sidebar-item a:hover {
        color: #ffffff;               /* White text on hover */
        background-color: #f0f0f0;    /* Blue background on hover */
        border-radius: 4px;
        display: block;               /* Make the entire li clickable */
        padding: 5px 10px;           /* Some padding for better effect */
        text-decoration: none;
        box-shadow: 0px 2px 6px rgba(0,0,0,0.1); /* subtle shadow */
    }

    /* Keep active page highlighted */
    .list-group-item.active {
        background-color: #1F2E8C !important;
        color: white !important;
         border: none;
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



<div class="col-md-3 mb-4" style="margin-top:100px;">  <!-- moved slightly down -->
    <ul class="list-group">
        <li class="list-group-item active" style="background-color:#1F2E8C; color:white; border:none;">
            IBEX iCard
        </li>
        <li class="list-group-item sidebar-item">
            <a href="{{ route('services.mobile') }}" class="text-primary">Mobile App Development</a>
        </li>
        <li class="list-group-item sidebar-item">
            <a href="{{ route('services.system') }}" class="text-primary">System Development</a>
        </li>
        <li class="list-group-item sidebar-item">
            <a href="{{ route('services.website') }}" class="text-primary">Website Development</a>
        </li>
        <li class="list-group-item sidebar-item">
            <a href="{{ route('services.elearning') }}" class="text-primary">E-Learning</a>
        </li>
        <li class="list-group-item sidebar-item">
            <a href="{{ route('services.price') }}" class="text-primary">Price</a>
        </li>
    </ul>
</div> 



            <!-- Main Content -->
            <div class="col-md-20text-center">
                <div class="text-center mb-500">
                    <img src="{{ asset('img/icard.jpg') }}" alt="IBEX iCard" style="max-width:300px;">
                </div>

                <!-- Header -->
                <h2 class="text-primary mb-50" style="font-weight:900; font-size:2.5rem;">IBEX ICard</h2>

                <!-- Normal paragraph text -->
                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    iCard empowers users to craft personalized digital business cards that reflect their unique brand identities. From incorporating logos and brand colors to integrating multimedia elements such as images and videos, iCard enables individuals and businesses to make a memorable first impression.
                </p>


                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Streamlined Sharing: Gone are the days of exchanging physical business cards. With iCard, sharing contact information is as simple as a few taps or clicks. Users can effortlessly distribute their digital business cards via email, text message, QR code, or social media, facilitating seamless networking across various platforms.
                </p>


                <p style="color:#2C3681; font-size:16px; text-align:justify;">
                    Virtual WhatsApp Store Integration: vCard goes beyond conventional networking by offering a seamless integration with WhatsApp. This innovative feature allows users to transform their vCard into a virtual storefront, enabling them to showcase products and services directly within the messaging app, thereby expanding their reach and enhancing customer engagement.
                </p>


                
            </div>
        </div>
    </div>
</div>
@endsection

