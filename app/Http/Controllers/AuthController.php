<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // needs password_confirmation field
        ]);

        // Only validated fields are used, so role=admin from the form is ignored.
        // The DB default gives the new user the "user" role.
        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/courses');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();      // protects against session fixation
            return redirect()->intended('/courses');
        }

        // One generic message: doesn't reveal whether the email exists
        return back()
            ->withErrors(['email' => 'The provided credentials are incorrect.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();          // destroys the old session
        $request->session()->regenerateToken();     // new CSRF token

        return redirect('/');
    }
}