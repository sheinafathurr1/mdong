<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Application;
use App\Models\TopikInterest;

class ReviewController extends Controller
{
    // 1. Menampilkan Daftar Antrean dan Riwayat
    public function index()
    {
        $dosenId = Auth::guard('dosen')->id();
        
        // Ambil ID semua topik milik dosen ini
        $topikIds = TopikInterest::where('dosen_id', $dosenId)->pluck('topik_id');

        // Aplikasi yang masih menunggu
        $menunggu = Application::with(['mahasiswa', 'topik'])
            ->whereIn('topik_id', $topikIds)
            ->where('status', 'APPLIED')
            ->orderBy('tanggal_submit', 'asc')
            ->paginate(9, ['*'], 'menunggu_page');

        // Aplikasi yang sudah diproses (Riwayat)
        $riwayat = Application::with(['mahasiswa', 'topik'])
            ->whereIn('topik_id', $topikIds)
            ->whereIn('status', ['APPROVED', 'REJECTED'])
            ->orderBy('tanggal_response', 'desc')
            ->paginate(10, ['*'], 'riwayat_page');

        return view('dosen.review.index', compact('menunggu', 'riwayat'));
    }

    // 2. Menampilkan Detail Portofolio Mahasiswa
    public function show($id)
    {
        $application = Application::with(['mahasiswa.projects.photos', 'topik'])->findOrFail($id);

        // Keamanan: Pastikan aplikasi ini melamar ke topik milik dosen yang sedang login
        abort_unless(Auth::guard('dosen')->user()->can('review', $application), 403, 'Anda tidak memiliki akses ke aplikasi ini.');

        return view('dosen.review.show', compact('application'));
    }

    // 3. Memproses Keputusan (Approve / Reject)
    public function update(Request $request, $id)
    {
        $application = Application::with('topik')->findOrFail($id);

        abort_unless(Auth::guard('dosen')->user()->can('review', $application), 403, 'Anda tidak memiliki akses ke aplikasi ini.');

        if ($application->status !== 'APPLIED') {
            return back()->with('error', 'Aplikasi ini sudah diproses sebelumnya.');
        }

        // 1. Validasi diubah menjadi APPROVED
        $request->validate([
            'status' => 'required|in:APPROVED,REJECTED'
        ]);

        $statusBaru = $request->status;

        // 2. Dikunci agar tidak race condition saat approval/reject bersamaan
        $gagalKarenaPenuh = DB::transaction(function () use ($application, $statusBaru) {
            $topik = TopikInterest::where('topik_id', $application->topik_id)->lockForUpdate()->first();

            if ($statusBaru === 'APPROVED') {
                if ($topik->limit_applied >= $topik->limit_bimbingan) {
                    return true;
                }

                $topik->increment('limit_applied');
            } else {
                // REJECTED: kembalikan slot reservasi yang terpakai saat apply.
                // Kuota bimbingan tidak disentuh karena memang belum pernah dikurangi.
                // Dijaga tidak sampai minus untuk aplikasi lama sebelum kolom ini ada.
                if ($topik->reservasi_applied > 0) {
                    $topik->decrement('reservasi_applied');
                }
            }

            return false;
        });

        if ($gagalKarenaPenuh) {
            return back()->with('error', 'Gagal menyetujui! Kuota bimbingan topik ini sudah penuh.');
        }

        // Simpan perubahan ke tabel Application
        $application->update([
            'status' => $statusBaru,
            'tanggal_response' => now(),
        ]);

        // 3. Pesan sukses
        $pesan = $statusBaru === 'APPROVED' ? 'Aplikasi mahasiswa berhasil disetujui!' : 'Aplikasi mahasiswa telah ditolak.';

        return redirect()->route('dosen.review.index')->with('success', $pesan);
    }
}