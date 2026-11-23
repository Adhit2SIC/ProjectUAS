<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;


class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('Auth.Login');
    }

  public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

public function logout(Request $request)
    {
       Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRegisterForm()
{
    return view('auth.register');
}

public function register(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'no_hp'    => 'nullable|string|max:20',
        'alamat'   => 'nullable|string',
        'password' => 'required|string|min:6|confirmed',
    ], [
        'name.required'      => 'Nama lengkap wajib diisi.',
        'email.required'     => 'Email wajib diisi.',
        'email.unique'       => 'Email sudah terdaftar, silakan login.',
        'password.min'       => 'Password minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $dataUser = [
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
    ];

    if (Schema::hasColumn('users', 'peran')) {
        $dataUser['peran'] = 'pelanggan';
    }
    if (Schema::hasColumn('users', 'sisa_kuota_kg')) {
        $dataUser['sisa_kuota_kg'] = 0;
    }
    if (Schema::hasColumn('users', 'no_hp')) {
        $dataUser['no_hp'] = $validated['no_hp'] ?? null;
    }
    if (Schema::hasColumn('users', 'alamat')) {
        $dataUser['alamat'] = $validated['alamat'] ?? null;
    }

    $user = User::create($dataUser);

    Auth::guard('web')->login($user);
    $request->session()->regenerate();

    return redirect('/dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di Cuciin.Cuy.');
}
}

