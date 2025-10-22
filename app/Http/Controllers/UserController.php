<?php

namespace App\Http\Controllers;

use App\Models\User; // ✅ Add this line
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all(); // ✅ Now it will find the model
        return view('admin.users.index', compact('users'));
    }
     

    // Show the form
    public function create()
    {
        return view('layouts.useForm');
    }
public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'status' => 'required|in:active,block',
    ]);

    \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => \Hash::make($request->password),
        'status' => $request->status,
    ]);

    return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
}
}