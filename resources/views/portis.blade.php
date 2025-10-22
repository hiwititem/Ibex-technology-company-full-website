<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Portfolio</title>
    <link rel="icon" href="{{url('img/ibexlogo.jpg')}}" type="image/x-icon" />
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
  @include('partials.header')
    <body class="sub_page">

  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
   
    <!-- end header section -->
  </div>

  <!-- food section -->

<section class="portfolio_section layout_padding-bottom">
  <div class="container">
    <div class="heading_container heading_center">
    <h1>Portfolio 
    
    </h1>

    </div>

   @foreach(['website','app','system'] as $category)
  <h4 id="{{ $category }}">{{ ucfirst($category) }}</h4>
  <div class="scroll-container">
      <div class="row_posters">
          @foreach($portfolios->where('category', $category) as $item)
          <div class="col-sm-6 col-lg-4 all {{ $item->category }}">
              <div class="box">
                  <div class="img-box">
                      <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">
                      <div class="overlay">
                          <div class="text">
                              <h6>{{ $item->title }}</h6>
                              <p>{{ $item->description }}</p>
                              <a href="{{ $item->link }}" target="_blank">click here</a>
                          </div>
                      </div>
                  </div>
                  <div class="detail-box">
                      <div class="options">
                          <a href="{{ $item->link }}" target="_blank">view</a>
                      </div>
                  </div>
              </div>
          </div>
          @endforeach
      </div>
  </div>
@endforeach


 

  </div>
</section>


  <!-- end food section -->

 
    @include('partials.footer')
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
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.scroll-container').forEach(function(container) {
        const row = container.querySelector('.row_posters');
        let scrollPosition = 0;
        const scrollSpeed = 1; // pixels per frame

        function autoScroll() {
            scrollPosition += scrollSpeed;
            if (scrollPosition > row.scrollWidth - container.offsetWidth) {
                scrollPosition = 0; // reset to start
            }
            row.style.transform = `translateX(-${scrollPosition}px)`;
            requestAnimationFrame(autoScroll);
        }

        autoScroll();
    });
});
</script>

</body>
</body>
</html>