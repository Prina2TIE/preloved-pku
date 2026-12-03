<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Pekanbaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        if (Auth::user()->is_banned) {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun ini diblokir oleh admin.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register', ['kecamatan' => Pekanbaru::kecamatan()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => ['required', 'regex:~^(\+62|62|0)8[0-9]{8,12}$~'],
            'kecamatan' => ['required', Rule::in(Pekanbaru::kecamatan())],
            'campus' => 'nullable|string|max:100',
        ], [
            'phone.regex' => 'Nomor WhatsApp tidak valid (contoh: 081234567890).',
            'kecamatan.in' => 'Layanan ini hanya untuk wilayah Kota Pekanbaru.',
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Selamat datang di Preloved Pekanbaru!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}

