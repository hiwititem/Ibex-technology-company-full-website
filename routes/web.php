<?php
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\PortfolioController;
use App\Models\Blog;
use App\Models\Message;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Models\Portfolio;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/services/ibexcard', [ServiceController::class, 'ibexcard'])->name('services.ibexcard');
Route::get('/services/mobile', [ServiceController::class, 'mobile'])->name('services.mobile');
Route::get('/services/system', [ServiceController::class, 'system'])->name('services.system');
Route::get('/services/website', [ServiceController::class, 'website'])->name('services.website');
Route::get('/services/elearning', [ServiceController::class, 'elearning'])->name('services.elearning');
Route::get('/services/price', [ServiceController::class, 'price'])->name('services.price');
Route::get('/portis', [PortfolioController::class, 'portis'])->name('portis.index');
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/blogs', function () {
    $blogs = $blogs = Blog::latest()->get();
    
    return view('blogs.index',compact('blogs'));
});
Route::get('/postedBlog', function () {
    $blogs = $blogs = Blog::latest()->get();
    
    return view('admin.blogs.index',compact('postedBlog'));
});
Route::get('/admin/blogs', [BlogController::class, 'index'])->name('admin.blogs.index');
Route::get('/adu', [BlogController::class, ''])->name('admin.blogs.index');



Route::resource('blog', BlogController::class); // ensures blog.index exists

// admin page

//Route::get('/blog', function () {
   //// $blogs = Blog::latest()->get();
    //return view('blog', compact('blogs'));
//})->name('blog.frontend');


Route::prefix('admin')->name('blog.')->group(function () {
    Route::resource('blog', BlogController::class);
});

Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('portfolios', PortfolioController::class);
});
Route::resource('blogs', BlogController::class);


//Route::get('/blog', function () {
    //$blogs = Blog::latest()->get();
    //return view('blog', compact('blogs'));
//});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('blogs', BlogController::class);
});

Route::prefix('admin')->group(function () {
    Route::resource('blogs', BlogController::class);
});

// Admin Portfolio routes
Route::resource('portfolio', PortfolioController::class);
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('portfolio', PortfolioController::class);
});

Route::get('/postPortfolio', [BlogController::class, 'Portfolio'])->name('Portfolio.test');

Route::get('/test', [BlogController::class, 'test'])->name('blog.test');
Route::get('/post', [BlogController::class, 'test'])->name('blog.post');





Route::get('/portfolio', [PortfolioController::class, 'index']);

Route::get('/port', function () {// to see the portfolio page
    $portfolios =  Portfolio::latest()->get();
    
    
    return view('portis',compact('portfolios'));
});
Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('portfolios', PortfolioController::class);
});



Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('portfolios', PortfolioController::class);
});

Route::get('/poedit', function () {
     $portfolios =  Portfolio::latest()->get();
    return view('layouts.portipost',compact('portfolios'));
});
Route::get('/posted', function () {
    $blogs = $blogs = Blog::latest()->get();
    
    return view('admin.blogs.index',compact('blogs'));
});
Route::get('/adminMessage', function () {
    $messages = Message::all();
    return view('admin.messages.index',compact('messages'));
});
Route::get('/admin', function () {
    return view('SubViews.aboutus');
});

Route::get('/post', function () {
    return view('SubViews.post');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/app', function () {
    return view('layouts.app');
});
Route::get('/edit', function () {
    return view('SubViews.edit');
});
Route::get('/comp', function () {
    return view('SubViews.compo');
});
Route::get('/dash', function () {
    return view('dashboard');
});
Route::get('/postedBlog', function () {
    $blogs = $blogs = Blog::latest()->get();
    return view('blogs.index');
})->name('postedBlog');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/inter', function () {
    return view('layouts.intern');
})->name('inter');

Route::get('/job', function () {
    return view('layouts.job');
})->name('job');


Route::get('/blogPost', function () {
    return view('admin.blogs.edit');
});
Route::get('/form', function () {
    return view('layouts.useForm');
});

Route::resource('users', UserController::class);


Route::get('login', function() {
    return view('auth.login');
})->name('login');

Route::post('login', [AuthController::class, 'login'])->name('login.custom');


Route::group(['middleware' => 'auth'], function () {
    Route::get('admin', function () {
        return view('admin.index'); // your admin page
    })->name('admin.index');
});



Route::get('/clients', [TestimonialController::class, 'index']);

   Route::get('/portfolioCreate', function () {
    return view('admin.portfolios.create');
}); 
Route::get('/blogCreate', function () {
    return view('admin.blogs.create');
}); 


Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');





// Admin Messages Routes
Route::get('admin/messages', [ContactController::class, 'index'])->name('admin.messages.index');
Route::get('admin/messages/{id}', [ContactController::class, 'show'])->name('admin.messages.show');