<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use App\Models\Blog;       // Make sure Blog model is imported
use App\Models\Portfolio; 
use App\Http\Controllers\BlogController; // Example, if you also use portfolios

class HomeController extends Controller
{
    public function index() // or whatever method renders the view
{
    // Get the most recent blog post
    $recentBlog = Blog::latest()->first();

    // Pass it to the view
    return view('home', compact('recentBlog'));
}

public function boot()
{
    View::composer('footer', function ($view) {
        $view->with('recentBlog', Blog::latest()->first());
    });
}

}