<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;

class DosenKtfSeeder extends Seeder
{
    /**
     * Akun dosen pembimbing Aplikasi TA KTF.
     * Jalankan: php artisan db:seed --class=DosenKtfSeeder --force
     *
     * - Username = kode dosen huruf kecil (mis. "ara"), password awal "password".
     * - Email masih placeholder <kode>@dosen.mdong.local: minta dosen menggantinya
     *   di menu Profil supaya fitur lupa password bisa dipakai.
     * - Aman dijalankan ulang: akun yang sudah ada TIDAK ditimpa (password &
     *   data profil yang sudah diubah dosen tetap).
     */
    public function run(): void
    {
        $daftar = [
            // [kode, nama lengkap & gelar]  -- urutan sesuai Topik 1..17
            ['ARA', 'Dr. Arini Arumsari, S.Ds., M.Ds.'],
            ['AHN', 'Aldi Hendrawan, S.Ds., M.Ds'],
            ['YNK', 'Ahda Yunia Sekar, S.Sn., M.Sn.'],
            ['CIT', 'Citra Puspitasarai, S.Ds., M.Ds.'],
            ['FJC', 'Prof. Dr. Fajar Ciptandi, S.Ds., M.Ds.'],
            ['FDI', 'Dr. Faradillah Nursari, B.Des., M.Ds.'],
            ['GKO', 'Gina Takao Shobiro, S.Sn., M.Ds.'],
            ['LKU', 'Liandra Khansa U., S.Sn., M.Ds.'],
            ['MGR', 'M. Sigit Ramadhan., S.Pd., M.Sn.'],
            ['MRC', 'Marissa Cory Agustina, S.Sn., M.Sn.'],
            ['MRO', 'Morinta Rosandini, S.Ds., M.Ds.'],
            ['RFB', 'Rima Febriani, S.I.Kom., M.A.B.'],
            ['SRU', 'Sari Yuningsih, S.Pd., M.Ds.'],
            ['WNU', 'Widia Nur Utami B., S.Ds., M.Ds., Ph.D.'],
            ['TLS', 'Tiara Larissa, S.Sn., M.Ds.'],
            ['JEN', 'Jeng Oetari, S.Sn., M.Ds.'],
            ['SWP', 'Shella Wardhani, S.Sn., M.Ds.'],
        ];

        $baru = 0;

        foreach ($daftar as [$kode, $nama]) {
            $username = strtolower($kode);

            $dosen = Dosen::firstOrCreate(
                ['username' => $username],
                [
                    'email' => $username . '@dosen.mdong.local',
                    'password' => 'password', // otomatis di-hash lewat mutator model
                    'nama' => $nama,
                    'kode' => $kode,
                    'program_studi' => 'S1 Kriya',
                    'is_admin' => 'NO',
                ]
            );

            if ($dosen->wasRecentlyCreated) {
                $baru++;
            }
        }

        $this->command?->info($baru . ' akun dosen baru dibuat, ' . (count($daftar) - $baru) . ' sudah ada (tidak diubah). Password awal: password');
    }
}
