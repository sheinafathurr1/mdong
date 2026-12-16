<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Requests\Dosen\StoreTopikInterestRequest;
use App\Models\TopikInterest;
use App\Models\Periode;
use App\Models\Project;
use Illuminate\Validation\Rule;
use App\Support\RichText;

class TopikInterestController extends Controller
{
    // 1. Menampilkan daftar topik dan mengecek izin pembuatan topik baru
    public function index()
    {
        $dosenId = Auth::guard('dosen')->id();

        $topiks = TopikInterest::with('periode')
                    ->where('dosen_id', $dosenId)
                    ->join('periode', 'topik_interest.periode_id', '=', 'periode.periode_id')
                    ->orderByDesc('periode.start_date')
                    ->select('topik_interest.*')
                    ->paginate(10);

        // Cek Periode Aktif
        $periodeAktif = Periode::aktif()->first();

        $canCreate = false;
        $pesanBlokir = 'Tidak ada periode akademik yang sedang aktif.';

        if ($periodeAktif) {
            // Cek apakah dosen sudah buat topik di periode ini
            $topikAda = TopikInterest::where('dosen_id', $dosenId)
                                     ->where('periode_id', $periodeAktif->periode_id)
                                     ->exists();
            if (!$topikAda) {
                $canCreate = true;
            } else {
                $pesanBlokir = 'Anda sudah memiliki 1 topik pada periode aktif ini.';
            }
        }

        return view('dosen.topik.index', compact('topiks', 'canCreate', 'pesanBlokir'));
    }

    // 2. Menampilkan Form Tambah Topik (Proteksi Akses URL)
    public function create()
    {
        $periodeAktif = Periode::aktif()->first();

        if (!$periodeAktif) {
            return redirect()->route('dosen.topik.index')->with('error', 'Pembuatan topik ditutup. Tidak ada periode akademik yang sedang aktif saat ini.');
        }

        $topikAda = TopikInterest::where('dosen_id', Auth::guard('dosen')->id())
                                 ->where('periode_id', $periodeAktif->periode_id)
                                 ->exists();
                                 
        if ($topikAda) {
            return redirect()->route('dosen.topik.index')->with('error', 'Akses ditolak. Anda sudah membuat topik untuk periode aktif ini. Maksimal 1 topik per periode.');
        }

        return view('dosen.topik.create', compact('periodeAktif'));
    }

    // 3. Menyimpan Topik ke Database (Proteksi Form Resubmission)
    public function store(StoreTopikInterestRequest $request)
    {
        $periodeAktif = Periode::aktif()->first();

        if (!$periodeAktif || $request->periode_id != $periodeAktif->periode_id) {
            return redirect()->route('dosen.topik.index')->with('error', 'Gagal menyimpan. Periode tidak valid atau sudah ditutup.');
        }

        $topikAda = TopikInterest::where('dosen_id', Auth::guard('dosen')->id())
                                 ->where('periode_id', $periodeAktif->periode_id)
                                 ->exists();

        if ($topikAda) {
            return redirect()->route('dosen.topik.index')->with('error', 'Gagal menyimpan. Anda sudah memiliki topik pada periode ini.');
        }

        TopikInterest::create([
            'dosen_id' => Auth::guard('dosen')->id(),
            'periode_id' => $request->periode_id,
            'nama_topik' => $request->nama_topik,
            'deskripsi' => $request->deskripsi,
            'requirement' => $request->requirement,
            'teknik' => $this->urutkanPilihan($request->input('teknik', []), Project::TEKNIK_OPTIONS),
            'metode' => $this->urutkanPilihan($request->input('metode', []), Project::SKILL_SET_OPTIONS),
            'file_presentasi' => $request->hasFile('file_presentasi') ? $this->simpanFilePresentasi($request->file('file_presentasi')) : null,
            'limit_bimbingan' => $request->limit_bimbingan,
            'limit_applied' => 0,
        ]);

        return redirect()->route('dosen.dashboard')->with('success', 'Topik Interest berhasil dipublikasikan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $topik = TopikInterest::with('periode')
                    ->where('topik_id', $id)
                    ->where('dosen_id', Auth::guard('dosen')->id())
                    ->firstOrFail();

        // VALIDASI: Cek apakah periode topik ini masih aktif
        $now = now();
        $isPeriodeAktif = $topik->periode->is_active && $now->between($topik->periode->start_date, $topik->periode->end_date);
        
        if (!$isPeriodeAktif) {
            return redirect()->route('dosen.topik.index')->with('error', 'Akses ditolak. Topik ini sudah menjadi riwayat karena periodenya telah berakhir atau dinonaktifkan.');
        }

        return view('dosen.topik.edit', compact('topik'));
    }

    // Memproses update data
    public function update(Request $request, $id)
    {
        $topik = TopikInterest::with('periode')
                    ->where('topik_id', $id)
                    ->where('dosen_id', Auth::guard('dosen')->id())
                    ->firstOrFail();

        // VALIDASI: Cek apakah periode topik ini masih aktif
        $now = now();
        $isPeriodeAktif = $topik->periode->is_active && $now->between($topik->periode->start_date, $topik->periode->end_date);
        
        if (!$isPeriodeAktif) {
            return redirect()->route('dosen.topik.index')->with('error', 'Update dibatalkan. Topik ini sudah menjadi riwayat.');
        }

        // Bersihkan HTML dari editor rich text sebelum divalidasi & disimpan
        $request->merge([
            'deskripsi' => RichText::sanitize($request->input('deskripsi')),
            'requirement' => RichText::sanitize($request->input('requirement')),
        ]);

        $request->validate([
            'nama_topik' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:20000',
            'requirement' => 'nullable|string|max:20000',
            'teknik' => 'nullable|array',
            'teknik.*' => ['distinct', Rule::in(Project::TEKNIK_OPTIONS)],
            'metode' => 'nullable|array',
            'metode.*' => ['distinct', Rule::in(Project::SKILL_SET_OPTIONS)],
            'limit_bimbingan' => 'required|integer|min:' . max(1, $topik->limit_applied),
            'file_presentasi' => 'nullable|file|extensions:pdf,ppt,pptx|max:10240',
            'hapus_file_presentasi' => 'nullable|boolean',
        ], [
            'deskripsi.required' => 'Deskripsi topik wajib diisi.',
            'limit_bimbingan.min' => 'Kuota tidak boleh lebih kecil dari jumlah mahasiswa yang sudah diterima (' . $topik->limit_applied . ').',
            'file_presentasi.extensions' => 'File presentasi harus berformat PDF, PPT, atau PPTX.',
            'file_presentasi.max' => 'Ukuran file presentasi maksimal 10 MB.',
        ]);

        $data = $request->only(['nama_topik', 'deskripsi', 'requirement', 'limit_bimbingan']);
        $data['teknik'] = $this->urutkanPilihan($request->input('teknik', []), Project::TEKNIK_OPTIONS);
        $data['metode'] = $this->urutkanPilihan($request->input('metode', []), Project::SKILL_SET_OPTIONS);

        // Ganti atau hapus file slide presentasi
        if ($request->hasFile('file_presentasi') || $request->boolean('hapus_file_presentasi')) {
            if ($topik->file_presentasi) {
                Storage::disk('public')->delete($topik->file_presentasi);
            }

            $data['file_presentasi'] = $request->hasFile('file_presentasi')
                ? $this->simpanFilePresentasi($request->file('file_presentasi'))
                : null;
        }

        $topik->update($data);

        return redirect()->route('dosen.topik.index')->with('success', 'Topik Interest berhasil diperbarui!');
    }

    // Simpan slide dengan nama acak + ekstensi yang sudah divalidasi (pdf/ppt/pptx),
    // bukan ekstensi hasil tebakan isi file, supaya file berbahaya tidak bisa
    // tersimpan sebagai .php di folder public.
    private function simpanFilePresentasi(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());

        return $file->storeAs('topik-presentasi', Str::random(40) . '.' . $ext, 'public');
    }

    // Simpan pilihan teknik/skill set mengikuti urutan daftar baku (null kalau kosong)
    private function urutkanPilihan(array $dipilih, array $semuaOpsi): ?array
    {
        $hasil = array_values(array_intersect($semuaOpsi, $dipilih));

        return $hasil ?: null;
    }
}
