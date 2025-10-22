<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ibex Admin</title>
    <link rel="icon" href="{{url('img/ibex.logo.jpg')}}" type="image/x-icon" />
    <link rel="stylesheet" href="{{url("asset/plugins/bootstrap/dist/css/bootstrap.min.css")}}">
        <link rel="stylesheet" href="{{url('asset/plugins/fontawesome-free/css/all.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/icon-kit/dist/css/iconkit.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/ionicons/dist/css/ionicons.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/perfect-scrollbar/css/perfect-scrollbar.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/jvectormap/jquery-jvectormap.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/tempusdominus-bootstrap-4/build/css/tempusdominus-bootstrap-4.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/weather-icons/css/weather-icons.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/c3/c3.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/owl.carousel/dist/assets/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/plugins/owl.carousel/dist/assets/owl.theme.default.min.css')}}">
        <link rel="stylesheet" href="{{url('asset/dist/css/theme.min.css')}}">
        <script src="src/js/vendor/modernizr-2.8.3.min.js"></script>
       @yield('style')
</head>
<body>
    <div class="wrapper">
     @include('layouts.partials.header')
         <div class="page-wrap">

               @include('layouts.partials.sidebar')
         <div class="main-content">
                    <div class="container-fluid">
               @yield('content')

               
          </div>
     </div>
           <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <script>window.jQuery || document.write('<script src="src/js/vendor/jquery-3.3.1.min.js"><\/script>')</script>
        <script src="{{asset('asset/plugins/popper.js/dist/umd/popper.min.js')}}"></script>
        <script src="{{asset('asset/plugins/bootstrap/dist/js/bootstrap.min.js"')}}></script>
        <script src="{{asset('asset/plugins/perfect-scrollbar/dist/perfect-scrollbar.min.js')}}"></script>
        <script src="{{asset('asset/plugins/screenfull/dist/screenfull.js')}}"></script>
        <script src="{{asset('asset/plugins/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('asset/plugins/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
        <script src="{{asset('asset/plugins/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('asset/plugins/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js')}}"></script>
        <script src="{{asset('asset/plugins/jvectormap/jquery-jvectormap.min.js')}}"></script>
        <script src="{{asset('asset/plugins/jvectormap/tests/assets/jquery-jvectormap-world-mill-en.js')}}"></script>
        <script src="{{asset('asset/plugins/moment/moment.js')}}"></script>
        <script src="{{asset('asset/plugins/tempusdominus-bootstrap-4/build/js/tempusdominus-bootstrap-4.min.js')}}"></script>
        <script src="{{asset('asset/plugins/d3/dist/d3.min.js')}}"></script>
        <script src="{{asset('asset/plugins/c3/c3.min.js')}}"></script>
        <script src="{{asset('asset/js/tables.js')}}"></script>
        <script src="{{asset('asset/js/widgets.js')}}"></script>
        <script src="{{asset('asset/js/charts.js')}}"></script>
        <script src="{{asset('asset/dist/js/theme.min.js')}}"></script>
        <!-- Google Analytics: change UA-XXXXX-X to be your site's ID. -->
                
     @yield('scripts')
</body>
</html>