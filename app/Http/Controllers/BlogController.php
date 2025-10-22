<?php 
namespace App\Http\Controllers;
 use App\Models\Blog; use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Storage;
  
     class BlogController extends Controller { 
        
        public function index()
{
    $blogs = Blog::orderBy('created_at', 'desc')->paginate(6); // first 6 blogs
    return view('blogs.index', compact('blogs'));
}

public function load(Request $request)
{
    if ($request->ajax()) {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(6, ['*'], 'page', $request->page);
        return view('blog.partials.blogs', compact('blogs'))->render();
    }
}

public function main()
{
    $blogs = Blog::latest()->get(); // all blogs for the main page
    return view('blog.main', compact('blogs'));
}

public function footerRecent()
{
    $recent = Blog::latest()->first(); // only the latest blog
    return view('partials.footer_recent', compact('recent'));
}
    public function create()
    {
    return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
    'title' => 'required|string|max:255',
    'description' => 'required|string',
    'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    'category' => 'required|string',
    ]);

    // Store image
    $imagePath = $request->file('image')->store('blogs', 'public');

    Blog::create([
    'title' => $validated['title'],
    'description' => $validated['description'],
    'image' => $imagePath,
    'category' => $validated['category'],
    ]);

    return redirect()->route('blog.index')->with('success', 'Blog created successfully.');
    }
     public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }
    // app/Http/Controllers/BlogController.php

    // ...

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $blog = Blog::findOrFail($id);

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->category = $request->category;

        // If image is uploaded, replace old one
        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::delete('public/' . $blog->image);
            }
            $path = $request->file('image')->store('blogs', 'public');
            $blog->image = $path;
        }

        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully!');
    }
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // Delete image from storage if exists
        if ($blog->image) {
            Storage::delete('public/' . $blog->image);
        }

        // Delete the blog record
        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully!');
    }
    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.show', compact('blog'));
    }
}

    
    
    