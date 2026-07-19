<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function index_login()
    {
        return view('auth.login');
    }
    public function index_register()
    {
        return view('auth.register');
    }
    public function login(Request $request)
    {
        // Validate the request data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to authenticate the user
        if (auth()->attempt($request->only('email', 'password'))) {
            // Authentication passed, return a success response
            return response()->json(['message' => 'Login successful'], 200);
        }

        // Authentication failed, return an error response
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    public function logout(Request $request)
    {
        // Log the user out
        auth()->logout();

        // Return a success response
        return response()->json(['message' => 'Logout successful'], 200);
    }
    public function register(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Create a new user
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Return a success response
        return redirect()->route('dashboard')->with('success', 'Registration successful. Please log in.');
       // return response()->json(['message' => 'Registration successful', 'user' => $user], 201);
    }
}
