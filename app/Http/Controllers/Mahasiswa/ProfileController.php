<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        $user = Auth::guard('mahasiswa')->user();
        return view('mahasiswa.profile', compact('user'));
    }

    // Memproses update profil
    public function update(Request $request)
    {
        $user = Auth::guard('mahasiswa')->user();

        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        // Validasi data yang boleh diubah
        $request->validate([
            'no_tlp' => 'nullable|string|max:20',
            'url_sosmed' => 'nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            // Akun hasil impor memakai email sementara; mahasiswa menggantinya
            // dengan email aktif supaya fitur "Lupa password" bisa dipakai.
            'email' => ['sometimes', 'required', 'email:rfc', 'max:255', Rule::unique('mahasiswa', 'email')->ignore($user->mahasiswa_id, 'mahasiswa_id')],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ]);

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        // Simpan pembaruan ke database
        // Catatan: Nama, NIM, Kelas, Angkatan, Email biasanya fix dari kampus
        // Form upload foto hanya mengirim field 'photo', jadi no_tlp/url_sosmed
        // cuma ditimpa kalau field-nya memang ikut dikirim (dari form kontak).
        if ($request->has('no_tlp')) {
            $user->no_tlp = $request->no_tlp;
        }

        if ($request->has('url_sosmed')) {
            $user->url_sosmed = $request->url_sosmed;
        }

        if ($request->hasFile('photo')) {
            // Hapus foto lama supaya tidak menumpuk file yatim di storage
            if ($user->visual_path) {
                Storage::disk('public')->delete($user->visual_path);
            }

            $user->visual_path = ImageOptimizer::store($request->file('photo'), 'profil-mahasiswa');
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Ganti password sendiri (misalnya setelah password direset oleh Admin Prodi)
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password:mahasiswa',
            'password' => 'required|string|min:8|max:72|confirmed|different:password_lama',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $user = Auth::guard('mahasiswa')->user();
        $user->password = $request->password; // dihash otomatis lewat mutator model
        $user->save();
        $request->session()->forget('perlu_ganti_password');

        return back()->with('success', 'Password berhasil diganti.');
    }
}