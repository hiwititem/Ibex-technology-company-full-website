<?php

namespace App\Http\Controllers;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    // app/Http/Controllers/TestimonialController.php

      public function index()
    {
        $testimonials = Testimonial::all();
         dd($testimonials); // -> uncomment to check controller runs and data exists
        return view('Home', compact('testimonials'));
    }
}