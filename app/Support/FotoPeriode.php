<?php

namespace App\Support;

use App\Models\Application;
use App\Models\Periode;
use App\Models\ProjectPhoto;
use App\Models\TopikInterest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * Pemantauan ukuran file upload & pembersihan foto portofolio periode lama.
 */
class FotoPeriode
{
    /**
     * Total ukuran semua file upload di disk public (byte), dikelompokkan per folder.
     *
     * @return array{total: int, folder: array<string, int>}
     */
    public static function ukuranPenyimpanan(): array
    {
        $disk = Storage::disk('public');
        $folder = [];
        $total = 0;

        foreach ($disk->allFiles() as $file) {
            if (str_starts_with(basename($file), '.')) {
                continue; // .gitignore, dll
            }
            $size = $disk->size($file);
            $nama = str_contains($file, '/') ? explode('/', $file)[0] : '(lainnya)';
            $folder[$nama] = ($folder[$nama] ?? 0) + $size;
            $total += $size;
        }

        arsort($folder);

        return ['total' => $total, 'folder' => $folder];
    }

    /**
     * Foto proyek milik mahasiswa yang sudah DITERIMA (APPROVED) di topik periode ini,
     * kecuali mahasiswa yang juga punya pengajuan di periode yang belum berakhir
     * (portofolionya mungkin masih dipakai).
     */
    public static function queryFoto(Periode $periode): Builder
    {
        $topikPeriode = TopikInterest::where('periode_id', $periode->periode_id)->pluck('topik_id');

        $topikBelumSelesai = TopikInterest::whereIn('periode_id',
            Periode::whereDate('end_date', '>=', now())->pluck('periode_id')
        )->pluck('topik_id');

        $mahasiswaIds = Application::where('status', 'APPROVED')
            ->whereIn('topik_id', $topikPeriode)
            ->whereNotIn('mahasiswa_id', Application::whereIn('topik_id', $topikBelumSelesai)->select('mahasiswa_id'))
            ->pluck('mahasiswa_id');

        return ProjectPhoto::whereHas('project', fn ($q) => $q->whereIn('mahasiswa_id', $mahasiswaIds));
    }

    /**
     * @return array{jumlah: int, ukuran: int}
     */
    public static function ringkasan(Periode $periode): array
    {
        $disk = Storage::disk('public');
        $paths = self::queryFoto($periode)->pluck('path');

        return [
            'jumlah' => $paths->count(),
            'ukuran' => $paths->sum(fn ($p) => $disk->exists($p) ? $disk->size($p) : 0),
        ];
    }

    /**
     * Hapus file & data foto proyek mahasiswa periode ini. Data proyek (judul,
     * teknik, narasi, dst) tetap disimpan.
     *
     * @return array{jumlah: int, ukuran: int}
     */
    public static function bersihkan(Periode $periode): array
    {
        $disk = Storage::disk('public');
        $jumlah = 0;
        $ukuran = 0;

        self::queryFoto($periode)->chunkById(200, function ($photos) use ($disk, &$jumlah, &$ukuran) {
            foreach ($photos as $photo) {
                if ($disk->exists($photo->path)) {
                    $ukuran += $disk->size($photo->path);
                    $disk->delete($photo->path);
                }
                $photo->delete();
                $jumlah++;
            }
        }, 'photo_id');

        return ['jumlah' => $jumlah, 'ukuran' => $ukuran];
    }

    public static function formatUkuran(int $bytes): string
    {
        if ($bytes >= 1024 ** 3) {
            return number_format($bytes / 1024 ** 3, 2, ',', '.') . ' GB';
        }
        if ($bytes >= 1024 ** 2) {
            return number_format($bytes / 1024 ** 2, 1, ',', '.') . ' MB';
        }

        return number_format($bytes / 1024, 0, ',', '.') . ' KB';
    }
}
