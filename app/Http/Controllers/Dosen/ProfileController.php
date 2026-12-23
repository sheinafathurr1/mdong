<?php

namespace App\Http\Controllers\Dosen;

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
        $user = Auth::guard('dosen')->user();
        return view('dosen.profile', compact('user'));
    }

    // Memproses update profil (data diri, kontak, link grup, foto)
    public function update(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $ignoreSaya = fn ($kolom) => Rule::unique('dosen', $kolom)->ignore($user->dosen_id, 'dosen_id');

        // 'sometimes': form upload foto hanya mengirim field 'photo', jadi field lain
        // cuma divalidasi & ditimpa kalau memang ikut dikirim dari form data diri
        $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', 'max:255', $ignoreSaya('email')],
            'nip' => ['sometimes', 'nullable', 'string', 'max:30', $ignoreSaya('nip')],
            'kode' => ['sometimes', 'required', 'string', 'max:10', 'alpha_num', $ignoreSaya('kode')],
            'no_tlp' => 'sometimes|nullable|string|max:20',
            'link_grup' => 'sometimes|nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'email.unique' => 'Email ini sudah dipakai dosen lain.',
            'nip.unique' => 'NIP ini sudah dipakai dosen lain.',
            'kode.unique' => 'Kode dosen ini sudah dipakai dosen lain.',
            'kode.alpha_num' => 'Kode dosen hanya boleh huruf dan angka.',
        ]);

        foreach (['nama', 'email', 'nip', 'no_tlp', 'link_grup'] as $kolom) {
            if ($request->has($kolom)) {
                $user->{$kolom} = $request->input($kolom);
            }
        }

        if ($request->has('kode')) {
            $user->kode = strtoupper($request->input('kode'));
        }

        if ($request->hasFile('photo')) {
            // Hapus foto lama supaya tidak menumpuk file yatim di storage
            if ($user->visual_path) {
                Storage::disk('public')->delete($user->visual_path);
            }

            $user->visual_path = ImageOptimizer::store($request->file('photo'), 'profil-dosen');
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Ganti password (wajib memasukkan password lama)
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password:dosen',
            'password' => 'required|string|min:8|confirmed|different:password_lama',
        ], [
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $user = Auth::guard('dosen')->user();
        $user->password = $request->password; // dihash otomatis lewat mutator model
        $user->save();

        $request->session()->forget('perlu_ganti_password');

        return back()->with('success', 'Password berhasil diganti.');
    }
}
