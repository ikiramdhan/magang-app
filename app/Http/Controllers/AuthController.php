<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! auth()->attempt($data + ['is_active' => 1], $r->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect('/');
    }

    public function logout(Request $r)
    {
        auth()->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/masuk');
    }

    public function home()
    {
        return redirect(auth()->user()->isMagang() ? '/magang' : '/panel');
    }
}
