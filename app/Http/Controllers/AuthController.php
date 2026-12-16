<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Autentikasi sederhana berbasis session (guard "web"):
 * masuk, daftar, dan keluar.
 */
class AuthController extends Controller
{
    public function form()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->isAdmin() ? '/admin' : '/profil');
        }

        return view('masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect(Auth::user()->isAdmin() ? '/admin' : '/');
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'alamat' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        // Pengguna baru dilokasikan di pusat Sidoarjo; bisa digeser lewat peta pada halaman profil.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'lat' => \App\Support\Geo::SIDOARJO['lat'],
            'lng' => \App\Support\Geo::SIDOARJO['lng'],
            'alamat' => $data['alamat'] ?? 'Sidoarjo Kota, Sidoarjo',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
