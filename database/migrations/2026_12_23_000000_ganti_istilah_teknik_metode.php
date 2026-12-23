<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Catatan UAT: penyesuaian istilah pada pilihan teknik & metode/skill set.
 * - REKATRAKIT       -> REKARAKIT (semua varian)
 * - KAJIAN BATIK     -> KAJIAN WASTRA
 * - ADOBE ILLUSTRATOR -> DIGITAL GRAPHIC DESIGN
 * Data lama di portofolio (project) dan Topik Interest ikut diperbarui
 * supaya tetap lolos validasi saat diedit.
 */
return new class extends Migration
{
    private const GANTI = [
        'REKATRAKIT UMUM' => 'REKARAKIT UMUM',
        'REKATRAKIT UMUM - WOVEN' => 'REKARAKIT UMUM - WOVEN',
        'REKATRAKIT UMUM - NON WOVEN' => 'REKARAKIT UMUM - NON WOVEN',
        'KAJIAN BATIK' => 'KAJIAN WASTRA',
        'ADOBE ILLUSTRATOR' => 'DIGITAL GRAPHIC DESIGN',
    ];

    public function up(): void
    {
        $this->terapkan(self::GANTI);
    }

    public function down(): void
    {
        $this->terapkan(array_flip(self::GANTI));
    }

    private function terapkan(array $peta): void
    {
        // Portofolio: satu nilai teks per kolom
        foreach (['teknik', 'metode'] as $kolom) {
            foreach ($peta as $lama => $baru) {
                DB::table('project')->where($kolom, $lama)->update([$kolom => $baru]);
            }
        }

        // Topik Interest: daftar JSON
        DB::table('topik_interest')
            ->select(['topik_id', 'teknik', 'metode'])
            ->orderBy('topik_id')
            ->chunk(100, function ($daftar) use ($peta) {
                foreach ($daftar as $topik) {
                    $ubah = [];

                    foreach (['teknik', 'metode'] as $kolom) {
                        $nilai = json_decode((string) $topik->{$kolom}, true);
                        if (! is_array($nilai)) {
                            continue;
                        }

                        $baru = array_values(array_map(fn ($v) => $peta[$v] ?? $v, $nilai));
                        if ($baru !== $nilai) {
                            $ubah[$kolom] = json_encode($baru);
                        }
                    }

                    if ($ubah) {
                        DB::table('topik_interest')->where('topik_id', $topik->topik_id)->update($ubah);
                    }
                }
            });
    }
};
