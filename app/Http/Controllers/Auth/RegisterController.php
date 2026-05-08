<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    public function registerForm()
    {
        if(auth()->check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {

        // validate fields
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|numeric|regex:/(01)[0-9]{9}/',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $credentials = $request->only('name', 'email', 'password','phone');

        // create user
        $user = User::create($credentials);

        // login user
        auth()->login($user);

        // redirect to dashboard
        return redirect()->intended('/');
    }
}
