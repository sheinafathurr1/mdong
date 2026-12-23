<?php

namespace App\Http\Controllers\Prodi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prodi\UpdateMahasiswaRequest;
use App\Models\Application;
use App\Models\Mahasiswa;
use App\Models\ProjectPhoto;
use App\Models\TopikInterest;
use App\Support\ImportMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// Modul Admin Prodi: kelola akun mahasiswa (cari, edit data, reset password, hapus akun).
class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Mahasiswa::query()
            ->withCount('projects')
            ->with(['applications' => fn ($q) => $q->whereIn('status', ['APPLIED', 'APPROVED'])->with('topik.dosen')])
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = '%' . trim($request->q) . '%';
                $q->where(fn ($w) => $w->where('nama', 'like', $keyword)
                    ->orWhere('nim', 'like', $keyword)
                    ->orWhere('username', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword));
            })
            ->when($request->filled('angkatan'), fn ($q) => $q->where('angkatan', $request->angkatan))
            ->orderByDesc('created_at')
            ->orderByDesc('mahasiswa_id')
            ->paginate(20)
            ->withQueryString();

        return view('dosen.prodi.mahasiswa.index', [
            'mahasiswa' => $mahasiswa,
            'total' => Mahasiswa::count(),
            'baruMingguIni' => Mahasiswa::where('created_at', '>=', now()->subDays(7))->count(),
            'daftarAngkatan' => Mahasiswa::query()->distinct()->orderByDesc('angkatan')->pluck('angkatan')->filter()->values(),
            'registrasiDibuka' => (bool) config('prata.registrasi_mahasiswa'),
        ]);
    }

    /**
     * Buat akun mahasiswa sekaligus dari file rekap prodi (.xlsx/.csv).
     * Username = NIM, password awal "password". NIM yang sudah punya akun dilewati.
     */
    public function import(Request $request, ImportMahasiswa $import)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'extensions:xlsx,csv'],
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'file.extensions' => 'Format file harus .xlsx atau .csv.',
        ]);

        $file = $request->file('file');

        try {
            $hasil = $import->dariFile($file->getRealPath(), $file->getClientOriginalName());
        } catch (RuntimeException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $pesan = "{$hasil['dibuat']} akun baru dibuat";
        if ($hasil['sudah_ada']) {
            $pesan .= ", {$hasil['sudah_ada']} NIM sudah punya akun (tidak diubah)";
        }
        $pesan .= '. Mahasiswa login dengan NIM dan password awal "password".';

        return redirect()->route('dosen.prodi.mahasiswa.index')
            ->with('success', $pesan)
            ->with('import_dilewati', $hasil['dilewati']);
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::withCount('projects')
            ->with(['applications' => fn ($q) => $q->with('topik.dosen')->latest('tanggal_submit')])
            ->findOrFail($id);

        $tahun = (int) now()->year;
        $daftarAngkatan = collect(range($tahun, 2000))
            ->push((int) $mahasiswa->angkatan)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('dosen.prodi.mahasiswa.edit', compact('mahasiswa', 'daftarAngkatan'));
    }

    public function update(UpdateMahasiswaRequest $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $data = $request->validated();

        $mahasiswa->update([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'angkatan' => (string) $data['angkatan'],
            'kelas' => $data['kelas'],
            'no_tlp' => $data['no_tlp'] ?: null,
            'email' => $data['email'],
            'username' => $data['username'],
        ]);

        return redirect()->route('dosen.prodi.mahasiswa.edit', $mahasiswa->mahasiswa_id)
            ->with('success', 'Data akun ' . $mahasiswa->nama . ' berhasil diperbarui.');
    }

    public function resetPassword(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'password_baru' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.max' => 'Password baru maksimal 72 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        $mahasiswa->password = $request->password_baru; // di-hash otomatis lewat mutator model
        $mahasiswa->save();

        return redirect()->route('dosen.prodi.mahasiswa.edit', $mahasiswa->mahasiswa_id)
            ->with('success', 'Password ' . $mahasiswa->nama . ' berhasil direset. Sampaikan password baru ke mahasiswa yang bersangkutan.');
    }

    /**
     * Hapus akun mahasiswa beserta portofolio, foto, dan pengajuan topiknya.
     * Slot kuota bimbingan/reservasi yang dipakai dikembalikan ke topik terkait.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $nama = $mahasiswa->nama;

        $fileDihapus = DB::transaction(function () use ($mahasiswa) {
            $applications = Application::where('mahasiswa_id', $mahasiswa->mahasiswa_id)->get();

            foreach ($applications as $app) {
                $topik = TopikInterest::where('topik_id', $app->topik_id)->lockForUpdate()->first();

                if ($topik) {
                    // APPLIED memakai slot reservasi; APPROVED memakai slot reservasi + kuota bimbingan.
                    // REJECTED sudah melepas slotnya saat ditolak.
                    if (in_array($app->status, ['APPLIED', 'APPROVED'], true) && $topik->reservasi_applied > 0) {
                        $topik->decrement('reservasi_applied');
                    }
                    if ($app->status === 'APPROVED' && $topik->limit_applied > 0) {
                        $topik->decrement('limit_applied');
                    }
                }

                $app->delete();
            }

            $projectIds = $mahasiswa->projects()->pluck('project_id');
            $file = ProjectPhoto::whereIn('project_id', $projectIds)->pluck('path')->all();

            if ($mahasiswa->visual_path) {
                $file[] = $mahasiswa->visual_path;
            }

            ProjectPhoto::whereIn('project_id', $projectIds)->delete();
            $mahasiswa->projects()->delete();
            $mahasiswa->delete();

            return $file;
        });

        // File dihapus setelah transaksi database berhasil
        if ($fileDihapus) {
            Storage::disk('public')->delete($fileDihapus);
        }

        return redirect()->route('dosen.prodi.mahasiswa.index')
            ->with('success', 'Akun ' . $nama . ' beserta portofolio dan pengajuannya berhasil dihapus.');
    }
}
