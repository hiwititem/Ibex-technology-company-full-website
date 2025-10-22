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


<body>
    @extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3>Login</h3></div>
            <div class="card-body">
                <form action="{{ route('login.custom') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Enter email" value="{{ old('email') }}">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Enter password">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Log In</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

                            </form>
                            <div class="register">
                                <p>Don't have an account? <a href="register.html">Create an account</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>
