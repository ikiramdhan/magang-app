<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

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

    public function setForm(Request $r, string $token)
    {
        return view('auth.set_password', ['token' => $token, 'email' => $r->query('email')]);
    }

    public function setSave(Request $r)
    {
        $d = $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed'],
            ['password.confirmed' => 'Konfirmasi password tidak sama.', 'password.min' => 'Password minimal 8 karakter.']);
        $status = Password::reset($d, function ($user, $pw) {
            $user->forceFill(['password' => $pw, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Link tidak valid atau sudah kedaluwarsa. Minta admin mengirim ulang undangan.'])->withInput($r->only('email'));
        }
        return redirect('/masuk')->with('ok', 'Password dibuat. Silakan masuk.');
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
