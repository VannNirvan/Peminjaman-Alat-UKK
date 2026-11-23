<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna sistem dengan paginasi dan pencarian.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Kata kunci pencarian nama atau username.
     * - 'role' (string, opsional): Filter berdasarkan role ('admin', 'petugas', 'peminjam').
     *
     * [PROSES]
     * 1. Menginisialisasi query builder untuk model User.
     * 2. Menerapkan kondisi filter pencarian dan role jika disediakan.
     * 3. Menjalankan query dengan pagination 10 data per halaman.
     *
     * [OUTPUT]
     * View 'admin.users.index' membawa koleksi paginasi $users dan filter aktif.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', "%{$keyword}%")
                  ->orWhere('username', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->orderBy('id_user', 'desc')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan formulir pendaftaran pengguna baru.
     *
     * [INPUT]
     * Tidak menerima parameter input eksternal.
     *
     * [PROSES]
     * Menyiapkan tampilan formulir penambahan pengguna.
     *
     * [OUTPUT]
     * View 'admin.users.create'.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan data pengguna baru ke database.
     *
     * [INPUT]
     * Request $request:
     * - 'nama_lengkap' (string, required, max 100)
     * - 'username' (string, required, unique, max 50)
     * - 'password' (string, required, min 6)
     * - 'role' (enum: admin, petugas, peminjam, required)
     *
     * [PROSES]
     * 1. Validasi input form sesuai aturan skema database.
     * 2. Hash password menggunakan Hash::make().
     * 3. Insert record user baru ke tabel users.
     * 4. Catat aktivitas pembuatan user baru ke tabel log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.users.index' dengan pesan notifikasi sukses.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'peminjam'])],
        ], [
            'username.unique' => 'Username tersebut telah digunakan, silakan pilih username lain.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda strip, atau garis bawah.',
            'password.min' => 'Password minimal berjumlah 6 karakter.',
        ]);

        $user = User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        LogService::log(
            'Tambah User',
            "Admin menambahkan user baru: '{$user->nama_lengkap}' (Username: {$user->username}, Role: {$user->role})."
        );

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$user->nama_lengkap} berhasil ditambahkan!");
    }

    /**
     * Menampilkan formulir edit data pengguna.
     *
     * [INPUT]
     * int $id (Primary Key id_user)
     *
     * [PROSES]
     * Mencari data pengguna berdasarkan id_user. Jika tidak ditemukan, menghasilkan 404.
     *
     * [OUTPUT]
     * View 'admin.users.edit' membawa objek $user.
     */
    public function edit(int $id): View
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna yang ada di database.
     *
     * [INPUT]
     * Request $request:
     * - 'nama_lengkap' (string, required, max 100)
     * - 'username' (string, required, unique kecuali diri sendiri, max 50)
     * - 'password' (string, nullable, min 6)
     * - 'role' (enum: admin, petugas, peminjam, required)
     * int $id (Primary key id_user pengguna yang diupdate)
     *
     * [PROSES]
     * 1. Validasi input request.
     * 2. Periksa apakah user mengganti password. Jika ya, hash password baru.
     * 3. Update atribut-atribut pengguna.
     * 4. Catat aktivitas pembaruan user ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.users.index' dengan pesan notifikasi sukses.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'peminjam'])],
        ]);

        $user->nama_lengkap = $validated['nama_lengkap'];
        $user->username = $validated['username'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        LogService::log(
            'Update User',
            "Admin memperbarui data pengguna: '{$user->nama_lengkap}' (ID #{$user->id_user}, Role: {$user->role})."
        );

        return redirect()->route('admin.users.index')->with('success', "Data pengguna {$user->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Menghapus akun pengguna dari database.
     *
     * [INPUT]
     * int $id (Primary key id_user pengguna yang akan dihapus)
     *
     * [PROSES]
     * 1. Menolak penghapusan jika admin mencoba menghapus akunnya sendiri yang sedang aktif.
     * 2. Menghapus record pengguna dari database.
     * 3. Mencatat aktivitas penghapusan pengguna ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.users.index' dengan pesan sukses atau error.
     */
    public function destroy(int $id): RedirectResponse
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $user = User::findOrFail($id);
        $namaUser = $user->nama_lengkap;
        $username = $user->username;

        $user->delete();

        LogService::log(
            'Hapus User',
            "Admin menghapus pengguna: '{$namaUser}' (Username: {$username}, ID #{$id})."
        );

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$namaUser} telah berhasil dihapus dari sistem.");
    }
}

