<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TopikInterest;
use App\Models\Application;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Support\FotoPeriode;

class DosenDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('dosen')->user();

        // 1. Cari periode yang benar-benar aktif saat ini
        $periodeAktif = Periode::aktif()->first();

        $topik = null;
        $sisaLimit = 0;
        $menungguReview = 0;

        // 2. Jika ada periode aktif, baru cari topik milik dosen ini untuk periode tersebut
        if ($periodeAktif) {
            $topik = TopikInterest::where('dosen_id', $user->dosen_id)
                                  ->where('periode_id', $periodeAktif->periode_id)
                                  ->first();

            // 3. Jika topiknya sudah dibuat, hitung statistiknya
            if ($topik) {
                $sisaLimit = $topik->limit_bimbingan - $topik->limit_applied;
                
                $menungguReview = Application::where('topik_id', $topik->topik_id)
                                             ->where('status', 'APPLIED')
                                             ->count();
            }
        }

        // 4. Khusus Admin Prodi: sebaran peserta semua topik di periode aktif (real-time dari database)
        $sebaran = null;
        $jumlahBelumDapatTopik = 0;
        $ukuranPenyimpanan = null;

        if ($user->is_admin === 'YES') {
            $sebaran = $periodeAktif
                ? TopikInterest::with('dosen')
                    ->withJumlahPeserta()
                    ->where('periode_id', $periodeAktif->periode_id)
                    ->orderBy('nama_topik')
                    ->get()
                : collect();

            $jumlahBelumDapatTopik = Mahasiswa::whereDoesntHave('applications', fn ($q) => $q->where('status', 'APPROVED'))->count();
            $ukuranPenyimpanan = FotoPeriode::ukuranPenyimpanan()['total'];
        }

        // Kirim $periodeAktif ke view agar bisa dikelola tampilannya
        return view('dosen.dashboard', compact('user', 'topik', 'sisaLimit', 'menungguReview', 'periodeAktif', 'sebaran', 'jumlahBelumDapatTopik', 'ukuranPenyimpanan'));
    }
}