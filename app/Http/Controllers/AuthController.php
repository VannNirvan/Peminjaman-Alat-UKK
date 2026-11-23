<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\LogService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     *
     * [INPUT]
     * Request $request (Request HTTP masuk)
     *
     * [PROSES]
     * Memeriksa apakah user sudah login. Jika sudah, arahkan langsung ke dashboard sesuai role.
     * Jika belum, tampilkan view halaman login auth.login.
     *
     * [OUTPUT]
     * View 'auth.login' atau RedirectResponse ke dashboard masing-masing role.
     */
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check() && !$request->has('role') && !$request->has('switch')) {
            $user = Auth::user();
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'petugas' => redirect()->route('petugas.dashboard'),
                'peminjam', 'siswa' => redirect()->route('peminjam.dashboard'),
                default => redirect()->route('peminjam.dashboard'),
            };
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi kredensial pengguna.
     *
     * [INPUT]
     * Request $request:
     * - 'username' (string, required)
     * - 'password' (string, required)
     *
     * [PROSES]
     * 1. Validasi input username dan password.
     * 2. Menjalankan Auth::attempt() dengan username dan password yang diberikan.
     * 3. Jika berhasil, regenerate session, catat aktivitas ke tabel log_aktivitas,
     *    dan redirect ke dashboard yang sesuai dengan role pengguna.
     * 4. Jika gagal, kembalikan ke formulir login dengan pesan error.
     *
     * [OUTPUT]
     * RedirectResponse ke dashboard sesuai role jika sukses, atau redirect back dengan error.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $usernameInput = trim($credentials['username']);

        // Dukungan alias 'siswa' -> 'peminjam' jika user mengetik 'siswa'
        if (strtolower($usernameInput) === 'siswa' && !\App\Models\User::where('username', 'siswa')->exists()) {
            $credentials['username'] = 'peminjam';
        } else {
            $credentials['username'] = $usernameInput;
        }

        $remember = $request->boolean('remember');

        // Jika masih ada sesi akun sebelumnya, logout terlebih dahulu agar pergantian akun berjalan mulus
        if (Auth::check()) {
            Auth::logout();
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            $user = Auth::user();

            // Catat log aktivitas login
            LogService::log(
                'Autentikasi Login',
                "Pengguna {$user->nama_lengkap} ({$user->username}) berhasil login ke sistem sebagai {$user->role}."
            );

            $notification = ['success' => "Selamat datang kembali, {$user->nama_lengkap}!"];

            return match (strtolower((string) $user->role)) {
                'admin' => redirect()->route('admin.dashboard')->with($notification),
                'petugas' => redirect()->route('petugas.dashboard')->with($notification),
                'peminjam', 'siswa' => redirect()->route('peminjam.dashboard')->with($notification),
                default => redirect()->route('peminjam.dashboard')->with($notification),
            };
        }

        return back()->withErrors([
            'username' => 'Username atau password yang dimasukkan tidak sesuai.',
        ])->onlyInput('username');
    }

    /**
     * Mengeluarkan pengguna dari sesi sistem (Logout).
     *
     * [INPUT]
     * Request $request (Request HTTP dengan session aktif)
     *
     * [PROSES]
     * 1. Mencatat aktivitas logout pengguna ke log_aktivitas jika user masih terautentikasi.
     * 2. Menjalankan Auth::logout().
     * 3. Invalidate session dan regenerate token CSRF.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'login' disertai pesan sukses.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            LogService::log(
                'Autentikasi Logout',
                "Pengguna {$user->nama_lengkap} ({$user->username}) telah logout dari sistem."
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout dari sistem.');
    }
}

