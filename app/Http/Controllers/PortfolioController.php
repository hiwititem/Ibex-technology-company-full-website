<?php
namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    // Show all portfolio items
    public function index()
    {
        // Get all portfolio items
        $portfolios = Portfolio::all();

        // Pass them to the view
        return view('admin.portfolios.index', compact('portfolios'));
    }
    public function home() {
    $portfolios = Portfolio::latest()->get(); // Fetch all portfolios
    return view('home', compact('portfolios'));
}

public function portis() {
    $portfolios = Portfolio::latest()->get(); // Fetch all portfolios
    return view('portis', compact('portfolios'));
}
 public function edit($id)
    {
        // Find the portfolio by id
        $portfolio = Portfolio::findOrFail($id);

        // Return the edit view and pass the portfolio data
        return view('admin.portfolios.edit', compact('portfolio'));
    }
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        // Validate request
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
        ]);

        // Update fields
        $portfolio->title = $request->title;
        $portfolio->category = $request->category;
        $portfolio->link = $request->link;
         if ($request->hasFile('image')) {
            $imageName = $request->file('image')->store('portfolio', 'public');
            $portfolio->image = $imageName;
        }

        $portfolio->save();

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portfolio updated successfully.');
    }
    public function show($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        // Return a view for showing the single portfolio item
        return view('admin.portfolios.show', compact('portfolio'));
    }
    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        // Optional: Delete the stored image file
        if ($portfolio->image && file_exists(storage_path('app/public/' . $portfolio->image))) {
            unlink(storage_path('app/public/' . $portfolio->image));
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portfolio item deleted successfully.');
    }
    // Show the form for creating a new portfolio item
    public function create()
    {
        return view('admin.portfolios.create');
    }

    // Store a new portfolio item
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif',
            'link' => 'nullable|url'
        ]);

        $path = $request->file('image')->store('portfolio', 'public');

        Portfolio::create([
            'title' => $request->title,
            'category' => $request->category,
            'image' => $path,
            'link' => $request->link,
        ]);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio item added!');
    }

    // Add edit, update, destroy methods as needed
}