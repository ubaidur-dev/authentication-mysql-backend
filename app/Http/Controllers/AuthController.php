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
        $email = $request->email;
        $password = $request->password;
        $role = $request->role; 

        $userExists = User::where('email', $email)->first();

        if (!$userExists) {
            return "This email address is not registered with us. Please create an account first to continue.";
        }

        $credentials = [
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        if (Auth::attempt($credentials)) {
            return "Authentication successful! Welcome back to your account.<br>Email: " . $email . "<br>Role: " . $role;
        }

        return "Invalid password or incorrect role selected. Please check your details and try again.";
    }

    public function handleSignup(Request $request)
    {
        try {
            $user = new User();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password); 
            $user->role = $request->role; 

            $user->save();

            return "Account created successfully! Welcome to your career journey.";

        } catch (Exception $e) {
            return "This email address is already registered. Please log in or use a different email.";
        }
    }

          public function showForgot()
{
    return view('forgot');
}

        public function handleForgot(Request $request)
        {
        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
        return "This email address is not recognized in our system. Please check the spelling or register first.";
        }

        return "Success! A password recovery link has been sent to " . $email . ". Please check your inbox.";
        }
}