@extends('layouts.home')
<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
 
  <title>About Ibex</title>
<link rel="icon" href="{{url('img/ibex.logo.jpg')}}" type="image/x-icon" />
  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{url('css/bootstrap.css')}}" />
<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="{{url('css/font-awesome.min.css')}}" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="{{url('css/style.css')}}" rel="stylesheet" />
  <!-- responsive style -->
  <link href="{{url('css/responsive.css')}}" rel="stylesheet" />

</head>

  

    <body>

      @include('partials.header')
 
    


        <!-- About Start -->
        <section class="about_section layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="img/photo_23_2025-07-29_14-12-07.jpg" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>Welcome to IBEX!</h2>
    <p>At IBEX Technologies & Promotion, we're dedicated to crafting innovative solutions at the intersection of privacy, technology, and promotion.</p>
    <p>With a focus on developing cutting-edge privacy devices, software solutions, and SaaS products, we empower businesses and individuals to navigate the digital landscape securely and efficiently.</p>
<br> 
    <h3>Our Mission</h3>
    <p>Our mission is to pioneer a future where privacy, technology, and promotion seamlessly intersect to empower businesses and individuals alike.</p>
<br> 
    <h3>Our Vision</h3>
    <p>Our vision is to lead the way in creating a digital landscape where privacy, technology, and promotion converge harmoniously.</p>

            
          </div>
        </div>
      </div>
    </div>
  </section>
        <!-- About End -->
  
      <div class="container-fluid guide py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    
                    <h1 class="mb-0">Meet Our Team</h1>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/biniyam.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                                
                                <div class="guide-icon rounded-pill p-2">
                                    <a class="btn btn-square footer_social rounded-circle mx-1" href=""><i class="fa fa-facebook"></i></a>
                                    <a class="btn btn-square rounded-circle mx-1" href=""><i class="fa fa-twitter"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-instagram"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-linkedin"></i></a>
                                </div>
                                
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                  
                                    <h4 class="mt-3">Biniyam Abera</h4>
                                    <p class="mb-0">CTO,IBEX</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/chereamlak.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                                <div class="guide-icon rounded-pill p-2">
                                    <a class="btn btn-square footer_social rounded-circle mx-1" href=""><i class="fa fa-facebook"></i></a>
                                    <a class="btn btn-square rounded-circle mx-1" href=""><i class="fa fa-twitter"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-instagram"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                   
                                    <h4 class="mt-3">Cheramlak</h4>
                                    <p class="mb-0">software Developer</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/sitra.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                               <div class="guide-icon rounded-pill p-2">
                                    <a class="btn btn-square footer_social rounded-circle mx-1" href=""><i class="fa fa-facebook"></i></a>
                                    <a class="btn btn-square rounded-circle mx-1" href=""><i class="fa fa-twitter"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-instagram"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <h4 class="mt-3">Sitra Kedir</h4>
                                    <p class="mb-0">CEO Assistance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="img/tesnim.jpg" class="img-fluid w-100 rounded-top" alt="Image">
                                </div>
                                <div class="guide-icon rounded-pill p-2">
                                    <a class="btn btn-square footer_social rounded-circle mx-1" href=""><i class="fa fa-facebook"></i></a>
                                    <a class="btn btn-square rounded-circle mx-1" href=""><i class="fa fa-twitter"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-instagram"></i></a>
                                    <a class="btn btn-square  rounded-circle mx-1" href=""><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                  
                                    <h4 class="mt-3">Tesnim</h4>
                                    <p class="mb-0">Team Leader</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid packages py-5">
            <div class="container ">
                <div class="mx-auto text-center mb-5" style="max-width: 500px;">
                    
                    <h1 class="mb-0">Join Our Team</h1>
                    
                </div>
                 <div class="container-fluid about ">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #2C3681 transparent #2C3681;">
                            <img src="img/photo_27_2025-07-29_14-12-07.jpg" class="img-fluid w-100 h-100" alt="">
                        </div>
                         <div class="tab-class text-center">
                        <h5 class="section-title text-center px-3"> As a Worker 🔔 </h5>
                         <a class="btn  rounded-pill py-3 px-5 mt-2" target="_blank"  href="job">click here</a>
                    </div>
                    </div>
                  <div class="col-lg-6 " >
                        
                        <div class="h-100" style="border: 50px solid; border-color: transparent #2C3681 transparent #2C3681;">
                            <img src="img/photo_24_2025-07-29_14-12-07.jpg" class="img-fluid w-100 h-100" alt="">
                        </div>
                        <div class="tab-class text-center">
                         <h5 class="section-title text-center px-3">As an Intern </h5>
                         <a class="btn border-color: transparent #13357B transparent #13357B; rounded-pill py-3 px-5 mt-2" target="_blank"  href="inter">click here</a>
                         </div>
                    </div>
                    </div>
                    
                </div>
            </div>
            
        </div>
        
            </div>
        </div>
          
          @include('partials.footer')
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/lightbox/js/lightbox.min.js"></script>
        
<script src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <!-- nice select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <!-- custom js -->
  <script src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
        <!-- Template Javascript -->
        <script src="js/main.js"></script>
          <script>
$(document).ready(function(){
  $(".partners_owl-carousel").owlCarousel({
    loop:true,
    margin:20,
    autoplay:true,
    autoplayTimeout:2000,  // 2 seconds delay
    autoplayHoverPause:false,
    smartSpeed:1000,       // smooth animation speed
    responsive:{
      0:{ items:2 },
      600:{ items:3 },
      1000:{ items:5 }
    }
  });
});


</script>
@push('scripts')
<script>
$(document).ready(function(){
  $(".partners_owl-carousel").owlCarousel({
    loop:true,
    margin:20,
    autoplay:true,
    autoplayTimeout:2000,
    autoplayHoverPause:false,
    smartSpeed:1000,
    responsive:{
      0:{ items:2 },
      600:{ items:3 },
      1000:{ items:5 }
    }
  });
});
</script>
@endpush
    </body>

</html>