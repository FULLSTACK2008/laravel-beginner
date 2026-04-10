<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signupUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:30',
            'email' => 'required|email',
            'password' => 'required|min:6|max:8',
            'pass' => 'required|min:6|max:8|same:password',
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.max' => 'Password cannot exceed 8 characters.',
            'pass.required' => 'Please confirm your password.',
            'pass.same' => 'Passwords do not match.',
        ]);
     
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        return redirect('/')->with('success', 'Registration completed successfully.');
    }

    public function loginUser(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|max:8',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.max' => 'Password cannot exceed 8 characters.',
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Logged in successfully.');
        }

        return back()->withErrors(['credentials' => 'Login failed. Please check your email and password.'])->withInput();
    }
}


 


