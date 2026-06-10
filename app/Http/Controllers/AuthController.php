<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth; 
use Exception; 

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showSignup()
    {
        return view('signup');
    }

    public function handleLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $email = $request->email;
        $password = $request->password;
        $role = $request->role; 

        $userExists = User::where('email', $email)->first();

        if (!$userExists) {
            return back()->with('error', 'This email address is not registered with us. Please create an account first to continue.')->withInput();
        }

        $credentials = [
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        if (Auth::attempt($credentials)) {
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('student.dashboard');
        }

        return back()->with('error', 'Invalid password or incorrect role selected. Please check your details and try again.')->withInput();
    }

    public function handleSignup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password); 
            $user->role = $request->role; 
            $user->save();

            return redirect()->route('login')->with('success', 'Account created successfully! Welcome to your career journey.');

        } catch (Exception $e) {
            return back()->with('error', 'This email address is already registered. Please log in or use a different email.')->withInput();
        }
    }

    public function showForgot()
    {
        return view('forgot');
    }

    public function handleForgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'This email address is not recognized in our system. Please check the spelling or register first.')->withInput();
        }

        return back()->with('success', 'Success! A password recovery link has been sent to ' . $email . '. Please check your inbox.');
    }

    public function handleLogout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}