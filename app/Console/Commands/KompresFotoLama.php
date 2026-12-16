<?php

namespace App\Console\Commands;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Support\FotoPeriode;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;

// Jalankan sekali setelah deploy: php artisan foto:kompres
// Mengecilkan foto proyek & foto profil yang sudah terlanjur diupload sebelum ada kompres otomatis.
class KompresFotoLama extends Command
{
    protected $signature = 'foto:kompres';

    protected $description = 'Kompres foto proyek & foto profil lama yang ukurannya masih besar';

    public function handle(): int
    {
        $sebelum = FotoPeriode::ukuranPenyimpanan()['total'];
        $jumlah = 0;

        ProjectPhoto::query()->chunkById(100, function ($photos) use (&$jumlah) {
            foreach ($photos as $photo) {
                $baru = ImageOptimizer::recompressExisting($photo->path, Project::FOLDER_FOTO);
                if ($baru) {
                    $photo->update(['path' => $baru]);
                    $jumlah++;
                }
            }
        }, 'photo_id');

        foreach ([[Mahasiswa::class, 'mahasiswa_id', 'profil-mahasiswa'], [Dosen::class, 'dosen_id', 'profil-dosen']] as [$model, $key, $folder]) {
            $model::whereNotNull('visual_path')->chunkById(100, function ($users) use ($folder, &$jumlah) {
                foreach ($users as $user) {
                    $baru = ImageOptimizer::recompressExisting($user->visual_path, $folder);
                    if ($baru) {
                        $user->visual_path = $baru;
                        $user->save();
                        $jumlah++;
                    }
                }
            }, $key);
        }

        $sesudah = FotoPeriode::ukuranPenyimpanan()['total'];

        $this->info($jumlah . ' foto dikompres. Penyimpanan: ' . FotoPeriode::formatUkuran($sebelum) . ' -> ' . FotoPeriode::formatUkuran($sesudah) . '.');

        return self::SUCCESS;
    }
}
