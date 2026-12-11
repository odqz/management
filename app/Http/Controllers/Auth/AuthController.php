<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Displays the form to log users in
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Logs the user in using the given details
     */
    public function login(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255'
        ]);

        Auth::attempt($validated);

        return redirect()->route('dashboard');
    }

    /**
     * Displays the form to create an account
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Creates an account using the given details
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'password' => 'required|string|max:255',
        ]);

        $user = User::create($validated);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
