<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if (!$user->is_approved) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda belum disetujui oleh pengurus RT. Silakan hubungi Ketua RT.',
                ])->onlyInput('email');
            }
            $request->session()->regenerate();
            \App\Models\ActivityLog::log('login', 'Melakukan login ke portal');
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    public function quickLogin($email)
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            Auth::login($user);
            request()->session()->regenerate();
            \App\Models\ActivityLog::log('login', 'Melakukan login cepat sebagai ' . $user->name);
            return redirect()->route('dashboard')->with('success', 'Selamat datang ' . $user->name . ' (' . strtoupper($user->role) . ')');
        }
        return redirect()->route('login')->with('error', 'User demo tidak ditemukan.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            \App\Models\ActivityLog::log('logout', 'Melakukan logout dari portal');
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:255',
            'status_warga' => 'required|in:tetap,kontrak',
            'no_kk' => 'required|string|max:20',
            'umur' => 'required|integer|min:0|max:150',
            'status_kk' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:100',
            'foto_ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoKtpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $file = $request->file('foto_ktp');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/ktp'), $fileName);
            $fotoKtpPath = 'uploads/ktp/' . $fileName;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'warga',
            'phone' => $request->phone,
            'address' => $request->address,
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => $request->status_warga,
            'no_kk' => $request->no_kk,
            'umur' => $request->umur,
            'status_kk' => $request->status_kk,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'foto_ktp' => $fotoKtpPath,
        ]);

        $user->update(['is_approved' => false]);

        \App\Models\ActivityLog::log('register', 'Mendaftar akun warga baru (pending approval): ' . $user->name);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu persetujuan dari Ketua RT.');
    }
}
