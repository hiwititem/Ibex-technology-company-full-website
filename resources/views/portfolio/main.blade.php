<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="{{url('css/bootstrap.css')}}" />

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
    <body class="sub_page">

  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
   
    <!-- end header section -->
  </div>

  <!-- food section -->

<section class="food_section layout_padding-bottom">
  <div class="container">
    <div class="heading_container heading_center">
      <h2>Portfolio</h2>
    </div>

   @foreach(['website','app','system'] as $category)
  <h1>{{ ucfirst($category) }}</h1>
  <div class="row_posters">
    @foreach($portfolios->where('category', $category) as $item)
      <div class="col-sm-6 col-lg-4 all {{ $item->category }}">
        <div class="box">
          <div class="img-box">
            <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">
          </div>
          <div class="detail-box">
            <div class="options">
              <h6><a href="{{ $item->link }}">view</a></h6>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endforeach

  </div>
</section>


  <!-- end food section -->

 
   <footer class="footer_section">
    <div class="container">
      
      <div class="row">
        <div class="col-md-4 footer-col">
          <div style="flex: 1 1 300px; margin-bottom: 100px;">
           
      <h4 style="margin-bottom: 10px;"><br><br><br></h4>
      <p><i class="fa fa-map" style="margin-right: 10px;"></i><strong>Address:</strong><br>
      Bambis, Addis Ababa,<br>
      Ethiopia, De Leopol Hotel's<br>
      Office Building, 6th Floor</p>

      <p><i class="fa fa-phone" style="margin-right: 10px;"></i><strong>Call Us:</strong><br>
      0988410000</p>

      <p><i class="fa fa-envelope" style="margin-right: 10px;"></i><strong>Email:</strong><br>
      <a href="mailto:info@ibex.et" style="color: #FFFFFF;">info@ibex.et</a></p>
    </div>
        </div>
        
        
        <div class="col-md-4 footer-col">
          
        </div>
        <div class="col-md-4 footer-col">
         <div class="imgbg" style="flex: 1 1 250px; margin-bottom: 20px; text-align: center;">
      <h4 style="margin-bottom: 10px;"><br><br>Recent Post</h4>
      <a href="blog">
      <img src="/img/photo_38_2025-07-29_14-12-07.jpg" alt="Recent Post" style="width: 300px; height: 200px; object-fit: cover; border-radius: 8px;" ></a>
      <p style="margin-top: 50px;">January 01 2025</p>
         </div>
        </div>
      </div>
      <div class="footer-info">
         <div><p >© 2024 | Crafted with <span >❤️</span> by 
        <strong>IBEX Technologies & Promotion PLC.</strong></div>
            <div class="footer_social">
              
              
                 <a href="https://web.facebook.com/profile.php?id=61555735284455&_rdc=1&_rdr#">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="https://x.com/IbexPlc40638">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="https://www.linkedin.com/company/ibexeth/posts/?feedView=all">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
              <a href="https://www.instagram.com/ibex_eth">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
              <a href="https://www.youtube.com/@iCard_ibex_et">
                <i class="fa fa-youtube" aria-hidden="true"></i>
              </a>
               <a href="https://www.youtube.com/@iCard_ibex_et">
                <i class="fa  fa-whatsapp" aria-hidden="true"></i>
              </a>
              
             
            </div>
            
          </div>
    </p>
      </div>
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="{{url('js/bootstrap.js')}}"></script>
  <!-- owl slider -->
  <script src="{{url('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js')}}">
  </script>
  <!-- isotope js -->
  <script src="{{url("https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js")}}"></script>
  <!-- nice select -->
  <script src="{{url('https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js')}}"></script>
  <!-- custom js -->
  <script src="{{url("js/custom.js")}}"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>
</body>
</html>