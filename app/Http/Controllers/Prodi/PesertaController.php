<?php

namespace App\Http\Controllers\Prodi;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\TopikInterest;
use App\Support\SimpleXlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Modul Admin Prodi: monitoring sebaran peserta per topik, assign mahasiswa
// yang belum dapat topik, hapus mahasiswa bimbingan, dan export rekap Excel.
class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $periode = Periode::untukRekap();
        $periodeAktif = Periode::aktif()->first();
        $isPeriodeAktif = $periode && $periodeAktif && $periode->periode_id === $periodeAktif->periode_id;

        $topiks = collect();
        if ($periode) {
            $topiks = TopikInterest::with([
                    'dosen',
                    'applications' => fn ($q) => $q->where('status', 'APPROVED')->with('mahasiswa')->orderBy('tanggal_response'),
                ])
                ->withJumlahPeserta()
                ->where('periode_id', $periode->periode_id)
                ->orderBy('nama_topik')
                ->get();
        }

        // Mahasiswa yang belum punya topik = belum punya aplikasi APPROVED sama sekali
        $belumDapatTopik = Mahasiswa::whereDoesntHave('applications', fn ($q) => $q->where('status', 'APPROVED'))
            ->with(['applications' => fn ($q) => $q->where('status', 'APPLIED')->with('topik')])
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('nama', 'like', $keyword)->orWhere('nim', 'like', $keyword));
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        // Topik tujuan assign: hanya di periode aktif & kuota bimbingan masih ada
        $topikTersedia = $isPeriodeAktif
            ? $topiks->filter(fn ($t) => $t->limit_applied < $t->limit_bimbingan)->values()
            : collect();

        return view('dosen.prodi.peserta.index', compact('periode', 'isPeriodeAktif', 'topiks', 'belumDapatTopik', 'topikTersedia'));
    }

    // Assign langsung mahasiswa ke sebuah topik (status langsung APPROVED)
    public function assign(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,mahasiswa_id',
            'topik_id' => 'required|exists:topik_interest,topik_id',
        ], [
            'topik_id.required' => 'Pilih topik tujuan terlebih dahulu.',
        ]);

        $periodeAktif = Periode::aktif()->first();
        $topik = TopikInterest::findOrFail($data['topik_id']);

        if (! $periodeAktif || $topik->periode_id !== $periodeAktif->periode_id) {
            return back()->with('error', 'Assign hanya bisa ke topik pada periode yang sedang aktif.');
        }

        $error = DB::transaction(function () use ($data) {
            // Kunci baris mahasiswa & topik supaya tidak bentrok dengan assign/approval lain
            $mahasiswa = Mahasiswa::where('mahasiswa_id', $data['mahasiswa_id'])->lockForUpdate()->first();
            $topik = TopikInterest::where('topik_id', $data['topik_id'])->lockForUpdate()->first();

            if (Application::where('mahasiswa_id', $mahasiswa->mahasiswa_id)->where('status', 'APPROVED')->exists()) {
                return 'Mahasiswa ini sudah memiliki topik bimbingan.';
            }

            if ($topik->limit_applied >= $topik->limit_bimbingan) {
                return 'Kuota bimbingan topik "' . $topik->nama_topik . '" sudah penuh. Minta dosen pemilik topik menambah kuota terlebih dahulu.';
            }

            // Lepas pengajuan yang masih menunggu di topik LAIN beserta slot reservasinya
            $pendingLain = Application::where('mahasiswa_id', $mahasiswa->mahasiswa_id)
                ->where('status', 'APPLIED')
                ->where('topik_id', '!=', $topik->topik_id)
                ->get();

            foreach ($pendingLain as $pending) {
                TopikInterest::where('topik_id', $pending->topik_id)->where('reservasi_applied', '>', 0)->decrement('reservasi_applied');
                $pending->delete();
            }

            // Kombinasi mahasiswa+topik unik di tabel application, jadi pakai ulang kalau sudah ada
            $existing = Application::where('mahasiswa_id', $mahasiswa->mahasiswa_id)
                ->where('topik_id', $topik->topik_id)
                ->first();

            if ($existing) {
                // Pengajuan APPLIED sudah memakai slot reservasi; yang REJECTED sudah dilepas
                if ($existing->status === 'REJECTED') {
                    $topik->increment('reservasi_applied');
                }

                $existing->update(['status' => 'APPROVED', 'tanggal_response' => now()]);
            } else {
                Application::create([
                    'mahasiswa_id' => $mahasiswa->mahasiswa_id,
                    'topik_id' => $topik->topik_id,
                    'tanggal_submit' => now(),
                    'tanggal_response' => now(),
                    'status' => 'APPROVED',
                ]);
                $topik->increment('reservasi_applied');
            }

            $topik->increment('limit_applied');

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Mahasiswa berhasil di-assign ke topik "' . $topik->nama_topik . '".');
    }

    // Hapus mahasiswa dari daftar bimbingan sebuah topik
    public function destroy($id)
    {
        $application = Application::with(['mahasiswa', 'topik'])
            ->where('application_id', $id)
            ->where('status', 'APPROVED')
            ->firstOrFail();

        DB::transaction(function () use ($application) {
            $topik = TopikInterest::where('topik_id', $application->topik_id)->lockForUpdate()->first();

            $application->delete();

            // Kembalikan slot kuota bimbingan & reservasi yang dipakai mahasiswa ini
            if ($topik->limit_applied > 0) {
                $topik->decrement('limit_applied');
            }
            if ($topik->reservasi_applied > 0) {
                $topik->decrement('reservasi_applied');
            }
        });

        return back()->with('success', $application->mahasiswa->nama . ' dihapus dari bimbingan topik "' . $application->topik->nama_topik . '". Mahasiswa kini bisa mendaftar topik lagi.');
    }

    // Export rekap sebaran peserta ke Excel (.xlsx)
    public function export()
    {
        $periode = Periode::untukRekap();

        if (! $periode) {
            return back()->with('error', 'Belum ada periode akademik untuk direkap.');
        }

        $topiks = TopikInterest::with([
                'dosen',
                'applications' => fn ($q) => $q->where('status', 'APPROVED')->with('mahasiswa'),
            ])
            ->where('periode_id', $periode->periode_id)
            ->orderBy('nama_topik')
            ->get();

        $rows = [['No', 'Topik', 'Dosen Pembimbing', 'Kode Dosen', 'Nama Mahasiswa', 'NIM', 'Kelas']];
        $no = 1;

        foreach ($topiks as $topik) {
            $peserta = $topik->applications->sortBy(fn ($app) => $app->mahasiswa->nama ?? '');

            if ($peserta->isEmpty()) {
                $rows[] = [$no++, $topik->nama_topik, $topik->dosen->nama ?? '-', $topik->dosen->kode ?? '-', '(belum ada peserta)', '', ''];
                continue;
            }

            foreach ($peserta as $app) {
                $rows[] = [
                    $no++,
                    $topik->nama_topik,
                    $topik->dosen->nama ?? '-',
                    $topik->dosen->kode ?? '-',
                    $app->mahasiswa->nama ?? '-',
                    $app->mahasiswa->nim ?? '-',
                    $app->mahasiswa->kelas ?? '-',
                ];
            }
        }

        $path = SimpleXlsxWriter::write($rows, 'Rekap Peserta', [6, 45, 32, 12, 32, 16, 14]);
        $filename = 'rekap-peserta-' . Str::slug($periode->nama_kode) . '-' . now()->format('Ymd-His') . '.xlsx';

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
