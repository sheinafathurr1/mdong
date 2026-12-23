<?php

namespace App\Http\Controllers;

use App\Support\ImportMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman awal (juga start_url aplikasi PWA): arahkan ke dashboard jika sudah login.
    public function home()
    {
        return $this->redirectJikaSudahLogin() ?? redirect()->route('login');
    }

    // 1. Menampilkan Halaman Login
    public function index()
    {
        return $this->redirectJikaSudahLogin() ?? view('auth.login');
    }

    private function redirectJikaSudahLogin()
    {
        if (Auth::guard('mahasiswa')->check()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        if (Auth::guard('dosen')->check()) {
            return redirect()->route('dosen.dashboard');
        }

        return null;
    }

    // 2. Memproses Login
    public function authenticate(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role_type' => 'required|in:mahasiswa,dosen'
        ]);

        // 2. Login mahasiswa memakai NIM (username akun hasil impor = NIM).
        //    Akun lama yang username-nya berbeda tetap bisa masuk dengan username.
        $identitas = trim($request->username);

        if ($request->role_type === 'mahasiswa') {
            $berhasil = Auth::guard('mahasiswa')->attempt(['username' => $identitas, 'password' => $request->password])
                || Auth::guard('mahasiswa')->attempt(['nim' => $identitas, 'password' => $request->password]);

            if ($berhasil) {
                $request->session()->regenerate();
                // Ingatkan untuk mengganti password awal hasil impor (dicek dari input, tanpa query tambahan).
                if (hash_equals(ImportMahasiswa::PASSWORD_AWAL, (string) $request->password)) {
                    $request->session()->put('perlu_ganti_password', true);
                }
                return redirect()->route('mahasiswa.dashboard');
            }

            return back()->withErrors([
                'login_error' => 'NIM atau password tidak valid.',
            ])->onlyInput('username', 'role_type');
        }

        // 3. Dosen & Admin Prodi memakai username (kode dosen)
        if (Auth::guard('dosen')->attempt(['username' => $identitas, 'password' => $request->password])) {
            $request->session()->regenerate();
            if (hash_equals(ImportMahasiswa::PASSWORD_AWAL, (string) $request->password)) {
                $request->session()->put('perlu_ganti_password', true);
            }
            return redirect()->route('dosen.dashboard');
        }

        return back()->withErrors([
            'login_error' => 'Username atau password tidak valid.',
        ])->onlyInput('username', 'role_type');
    }

    // 3. Memproses Logout (Fungsi yang terlewat)
    public function logout(Request $request)
    {
        // Cek guard mana yang sedang aktif, lalu logout
        if (Auth::guard('mahasiswa')->check()) {
            Auth::guard('mahasiswa')->logout();
        } elseif (Auth::guard('dosen')->check()) {
            Auth::guard('dosen')->logout();
        }

        // Hapus session agar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kembalikan ke halaman login
        return redirect('/login');
    }
}