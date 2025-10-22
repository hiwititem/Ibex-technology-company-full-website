<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Optional: check if status is active
            if($user->status !== 'active') {
                return back()->withErrors(['email' => 'Your account is blocked.']);
            }

            // Log in the user
            Auth::login($user);

            return redirect()->route('admin.index'); // or wherever your admin page is
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
}