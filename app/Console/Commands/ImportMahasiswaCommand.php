<?php

namespace App\Console\Commands;

use App\Support\ImportMahasiswa;
use Illuminate\Console\Command;
use RuntimeException;

class ImportMahasiswaCommand extends Command
{
    protected $signature = 'mahasiswa:import
                            {file : Path file .xlsx atau .csv berisi kolom NIM, Nama, Kelas}
                            {--password=password : Password awal untuk akun baru}';

    protected $description = 'Buat akun mahasiswa dari file rekap prodi (username = NIM). NIM yang sudah punya akun dilewati.';

    public function handle(ImportMahasiswa $import): int
    {
        $file = $this->argument('file');

        if (! is_file($file)) {
            $this->error("File tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        try {
            $hasil = $import->dariFile($file, $file, (string) $this->option('password'));
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("{$hasil['dibuat']} akun baru dibuat, {$hasil['sudah_ada']} sudah ada (tidak diubah), dari {$hasil['total']} baris data.");
        $this->line('Login mahasiswa: NIM + password "' . $this->option('password') . '".');

        foreach ($hasil['dilewati'] as $catatan) {
            $this->warn('Dilewati - ' . $catatan);
        }

        return self::SUCCESS;
    }
}
