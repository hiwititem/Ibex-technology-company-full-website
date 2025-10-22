<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
    <link rel="icon" href="{{url('img/ibex.logo.jpg')}}" type="image/x-icon" />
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

 

  <!-- food section -->

 <section class="food_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h1>BLOG
    <br> <br> 
    </h1>
        </div>

        <ul class="filters_menu d-flex flex-wrap justify-content-center gap-2 p-0 m-0">
    <li class="active" data-filter="*">All</li>
    <li data-filter=".technology">Technology</li>
    <li data-filter=".SaSS">SaSS</li>
    <li data-filter=".Visits">Visits</li>
    <li data-filter=".PR">PR</li>
</ul>

<div class="filters-content">
    <div class="row grid" id="blog-container">
    @foreach($blogs as $blog)
        <div class="col-sm-6 col-lg-4 all {{ $blog->category }}">
            <div class="box">
                <div class="img-box">
                    <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">
                </div>
                <div class="detail-box">
    <h5>{{ $blog->title }}</h5>
    <p class="description" data-full="{{ $blog->description }}"></p>  
    <a href="javascript:void(0)" class="toggle-description">Read More</a>
    <br> <br><br> <br> <br> <br>
</div>

            </div>
        </div>
    @endforeach
</div>

<!-- Laravel will render the "View More" pagination links here -->
<div class="btn-box number d-flex justify-content-center">
    {{ $blogs->links('pagination::bootstrap-4') }}
</div>

</div>





        

        

    </div>
</section>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var grid = document.querySelector('.grid');
        var iso = new Isotope(grid, {
            itemSelector: '.all',
            layoutMode: 'fitRows'
        });

        document.querySelectorAll('.filters_menu li').forEach(function(menuItem) {
            menuItem.addEventListener('click', function() {
                document.querySelectorAll('.filters_menu li').forEach(li => li.classList.remove('active'));
                this.classList.add('active');

                var filterValue = this.getAttribute('data-filter');
                iso.arrange({ filter: filterValue });
            });
        });
    });
</script>
{{-- Isotope JS --}}
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script>
    var $grid = $('.grid').isotope({
        itemSelector: '.all',
        layoutMode: 'fitRows'
    });

    $('.filters_menu li').on('click', function(){
        $('.filters_menu li').removeClass('active');
        $(this).addClass('active');
        var filterValue = $(this).attr('data-filter');
        $grid.isotope({ filter: filterValue });
    });
</script>


  <!-- end food section -->

  <!-- footer section -->
    @include('partials.footer')
  <!-- footer section -->

  <!-- jQery -->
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
  <!-- End Google Map -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initialize all descriptions with 20 words
    document.querySelectorAll(".description").forEach(function(p) {
        const fullText = p.getAttribute("data-full");
        const shortText = fullText.split(" ").slice(0, 20).join(" ") + "...";
        p.setAttribute("data-short", shortText);
        p.textContent = shortText;
    });

    // Toggle full/short text on click
    document.querySelectorAll(".toggle-description").forEach(function(btn) {
        btn.addEventListener("click", function() {
            const p = this.previousElementSibling; // the <p> before the link
            if (this.textContent === "Read More") {
                p.textContent = p.getAttribute("data-full");
                this.textContent = "Read Less";
            } else {
                p.textContent = p.getAttribute("data-short");
                this.textContent = "Read More";
            }
        });
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Get the hash from the URL (e.g., #technology)
    let hash = window.location.hash.substring(1); 
    
    if (hash) {
        // Remove "active" class from all filters
        document.querySelectorAll(".filters_menu li").forEach(el => el.classList.remove("active"));
        
        // Add "active" to the correct filter
        let targetFilter = document.querySelector(`.filters_menu li[data-filter='.${hash}']`);
        if (targetFilter) {
            targetFilter.classList.add("active");

            // Trigger click or filter logic
            let filterValue = targetFilter.getAttribute("data-filter");
            
            // If you’re using Isotope or MixItUp, call its filter method here.
            // For a simple case (hide/show manually):
            document.querySelectorAll(".grid .all").forEach(el => {
                el.style.display = el.classList.contains(hash) ? "block" : "none";
            });
        }
    }
});
</script>




</body>
</body>
</html>