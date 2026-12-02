<?php

namespace App\Http\Controllers\Store\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('themes.default.auth.login');
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'phone' => ['required', 'email'],
    //         'password' => ['required'],
    //     ]);

    //     if (Auth::guard('customer')->attempt($credentials, $request->filled('remember'))) {
    //         $request->session()->regenerate();

    //         return redirect()->intended(route('default.home'));
    //     }

    //     return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    // }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('customer')->attempt( $credentials, $request->boolean('remember') )) {
            $request->session()->regenerate();
            return redirect()->intended(route('default.home'));
        }

        return back()->withErrors([ 'phone' => 'Invalid phone number or password.',])->onlyInput('phone');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
