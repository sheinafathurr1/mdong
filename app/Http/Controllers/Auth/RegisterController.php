<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\RegisterMahasiswaRequest;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

// Pendaftaran akun mandiri untuk mahasiswa (dosen tetap dibuatkan oleh prodi).
class RegisterController extends Controller
{
    public function create()
    {
        if (Auth::guard('mahasiswa')->check()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        if (Auth::guard('dosen')->check()) {
            return redirect()->route('dosen.dashboard');
        }

        $tahunSekarang = (int) now()->year;

        return view('auth.register', [
            'dibuka' => (bool) config('prata.registrasi_mahasiswa'),
            'programStudi' => config('prata.program_studi'),
            'daftarAngkatan' => range($tahunSekarang, $tahunSekarang - 7),
        ]);
    }

    public function store(RegisterMahasiswaRequest $request)
    {
        $data = $request->validated();

        $mahasiswa = Mahasiswa::create([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'angkatan' => (string) $data['angkatan'],
            'kelas' => $data['kelas'],
            'no_tlp' => $data['no_tlp'],
            'email' => $data['email'],
            'username' => $data['username'],
            'password' => $data['password'], // di-hash otomatis lewat mutator model
            'program_studi' => config('prata.program_studi'),
        ]);

        // Pastikan tidak ada sesi dosen yang tertinggal, lalu langsung masuk
        Auth::guard('dosen')->logout();
        Auth::guard('mahasiswa')->login($mahasiswa);
        $request->session()->regenerate();

        $namaDepan = explode(' ', $mahasiswa->nama)[0];

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', "Akun berhasil dibuat. Selamat datang, {$namaDepan}! Lengkapi portofolio karya Anda, lalu pilih topik dosen.");
    }
}
