<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact</title>
    <link rel="icon" href="{{url('img/ibex.logo.jpg')}}" type="image/x-icon" />
    <link href="{{url('css/font-awesome.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="{{url('css/bootstrap.css')}}" />
  <!-- Custom styles for this template -->
  <link href="{{url('css/style.css')}}" rel="stylesheet" />
  <!-- responsive style -->
  <link href="{{url('css/responsive.css')}}" rel="stylesheet" />
</head>
<body>
@include('partials.header')
    <div class="container-fluid contact  py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h1 class="section-title px-3">Contact Us</h1> 
                  
                </div>
                <div class="row g-5 align-items-center">
                  
                    <div class="col-lg-4">
                        <div class=" rounded p-4">
                            <div class="text-center mb-4">
                                <i class="fa fa-map fa-3x "></i>
                                <h4 class="text-primary"><Address></Address></h4>
                                <p class="mb-0"> Bambis, Addis Ababa,<br>
                                    Ethiopia, De Leopol Hotel's<br>
                                         Office Building, 6th Floor</p>
                            </div>
                            <div class="text-center mb-4">
                                <i class="fa fa-phone fa-3x  mb-3"></i>
                                <h4 class="">Mobile</h4>
                                <p class="mb-0">+251 988410000</p>
                                
                            </div>
                           
                            <div class="text-center">
                                <i class="fa fa-envelope fa-3x  mb-3"></i>
                                <h4 class="">Email</h4>
                                <p class="mb-0">info@ibex.et</p>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        
                        @if(session('success'))
                           <div class="alert alert-success">
                               {{ session('success') }}
                             </div>
                               @endif     
                   
                   <h3 class="mb-2">Send us a message</h3>
                      <form action="{{ route('contact.send') }}" method="POST">
                           @csrf
                           
                           <div class="row g-3">
                            
                                 <div class="col-lg-10">
                                    <div class="form-floating">
                                        
                                       <input type="text" name="name" class="form-control border-4" placeholder="Your Name" required><br><br>
                                        </div>
                                       </div>
                                 
                                  <div class="col-lg-10">
                                    <div class="form-floating">
    <input type="email" class="form-control border-4"  name="email" placeholder="Your Email" required><br><br>
    </div>
                                </div>
                                       
                                  <div class="col-lg-10">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-4"  name="phone" value="{{ old('phone') }}" placeholder="Your phone" required><br><br> 

@error('phone')
    <span class="text-danger">{{ $message }}</span>
@enderror

    
    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="form-floating">
    <input type="text" class="form-control border-4"  name="subject" placeholder="Subject" required>
     </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="form-floating"><br><br>
    <textarea name="message" class="form-control border-4" style="height: 160px" placeholder="Your Message" required></textarea>  </div>
                                </div><br><br>
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <br><br>
    <button class="btn  w-100 py-3"  type="submit">Send Message</button>
    </div>
    <div class="form_container">
                                </div>
</form>
</div>
</div>
</div>


                        <br> <br>
                    </div>
                    <div class="col-12">
                        <div class="rounded">
                            <iframe
  width="100%"
  height="450"
  style="border:0; border-radius: 8px;"
  loading="lazy"
  allowfullscreen
  referrerpolicy="no-referrer-when-downgrade"
  src="https://www.google.com/maps?q=IBEX+Technologies+And+Promotion+PLC,+De+Leopol+Hotel+-+Bambis+|+አዲስ+አበባ+1165&output=embed">
</iframe>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- footer section -->
     @include('partials.footer')

  <!-- footer section -->

</body>
</html>