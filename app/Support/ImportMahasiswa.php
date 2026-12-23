<?php

namespace App\Support;

use App\Models\Mahasiswa;
use RuntimeException;

/**
 * Impor akun mahasiswa dari file rekap prodi (.xlsx atau .csv).
 *
 * Kolom yang dibaca (dicari dari baris judul, urutan bebas):
 *   NIM, Nama, Kelas, Program Studi (opsional).
 * Kolom lain (IPK, kode dosen, dll.) diabaikan dan tidak disimpan.
 *
 * Aturan akun:
 * - Username = NIM, password awal = $passwordAwal (default "password").
 * - Email sementara <nim>@mahasiswa.sihir-kriya.local (bisa diganti mahasiswa di Profil).
 * - Angkatan dari kode kelas (KR-48-01 -> 2024), cadangan dari 2 digit tahun di NIM.
 * - Nama dirapikan menjadi Huruf Kapital Di Awal Kata.
 * - Aman dijalankan ulang: NIM yang sudah punya akun dilewati, tidak ditimpa.
 */
class ImportMahasiswa
{
    public const DOMAIN_EMAIL_SEMENTARA = 'mahasiswa.sihir-kriya.local';

    /** Password awal akun hasil impor (mahasiswa diminta menggantinya setelah masuk). */
    public const PASSWORD_AWAL = 'password';

    public static function emailSementara(string $nim): string
    {
        return $nim . '@' . self::DOMAIN_EMAIL_SEMENTARA;
    }

    public static function pakaiEmailSementara(?string $email): bool
    {
        return $email !== null && str_ends_with($email, '@' . self::DOMAIN_EMAIL_SEMENTARA);
    }

    /**
     * @return array{dibuat: int, sudah_ada: int, dilewati: array<int, string>, total: int}
     */
    public function dariFile(string $path, string $namaAsli, string $passwordAwal = self::PASSWORD_AWAL): array
    {
        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        $baris = match ($ekstensi) {
            'xlsx' => SimpleXlsxReader::bacaSheetPertama($path),
            'csv', 'txt' => $this->bacaCsv($path),
            default => throw new RuntimeException('Format file harus .xlsx atau .csv.'),
        };

        return $this->dariBaris($baris, $passwordAwal);
    }

    /**
     * @param  array<int, array<int, string>>  $baris
     */
    public function dariBaris(array $baris, string $passwordAwal = self::PASSWORD_AWAL): array
    {
        [$posisiJudul, $kolom] = $this->cariJudul($baris);

        $hasil = ['dibuat' => 0, 'sudah_ada' => 0, 'dilewati' => [], 'total' => 0];
        $nimTerpakai = Mahasiswa::pluck('nim')->map(fn ($n) => (string) $n)->flip();
        $usernameTerpakai = Mahasiswa::pluck('username')->map(fn ($u) => strtolower($u))->flip();

        foreach (array_slice($baris, $posisiJudul + 1) as $i => $data) {
            $nomorBaris = $posisiJudul + $i + 2; // nomor baris versi Excel (mulai 1)
            $nim = preg_replace('/\D/', '', (string) ($data[$kolom['nim']] ?? ''));
            $nama = trim((string) ($data[$kolom['nama']] ?? ''));

            if ($nim === '' && $nama === '') {
                continue;
            }

            $hasil['total']++;

            if (strlen($nim) < 6 || strlen($nim) > 15) {
                $hasil['dilewati'][] = "Baris {$nomorBaris}: NIM \"{$nim}\" tidak valid.";
                continue;
            }
            if (mb_strlen($nama) < 3) {
                $hasil['dilewati'][] = "Baris {$nomorBaris} (NIM {$nim}): nama kosong.";
                continue;
            }
            if ($nimTerpakai->has($nim)) {
                $hasil['sudah_ada']++;
                continue;
            }
            if ($usernameTerpakai->has($nim)) {
                $hasil['dilewati'][] = "Baris {$nomorBaris} (NIM {$nim}): username {$nim} sudah dipakai akun lain.";
                continue;
            }

            $kelas = strtoupper(trim((string) ($data[$kolom['kelas']] ?? ''))) ?: null;
            $prodi = $kolom['prodi'] !== null ? trim((string) ($data[$kolom['prodi']] ?? '')) : '';

            Mahasiswa::create([
                'username' => $nim,
                'email' => self::emailSementara($nim),
                'password' => $passwordAwal, // di-hash lewat mutator model
                'nama' => self::rapikanNama($nama),
                'nim' => $nim,
                'program_studi' => $prodi !== '' ? $prodi : config('prata.program_studi', 'S1 Kriya'),
                'kelas' => $kelas,
                'angkatan' => (string) self::tebakAngkatan($kelas, $nim),
            ]);

            $nimTerpakai[$nim] = true;
            $usernameTerpakai[$nim] = true;
            $hasil['dibuat']++;
        }

        return $hasil;
    }

    /** "DEWI O'NEIL" -> "Dewi O'Neil", "SITI NUR S.PUTRI" -> "Siti Nur S.Putri" (contoh fiktif) */
    public static function rapikanNama(string $nama): string
    {
        $nama = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $nama)));

        return preg_replace_callback(
            "/(^|[\\s'\\-.])(\\p{Ll})/u",
            fn ($m) => $m[1] . mb_strtoupper($m[2]),
            $nama
        );
    }

    /** Kelas KR-48-xx -> angkatan 2024 (Telkom University: angkatan 48 = 2024). */
    public static function tebakAngkatan(?string $kelas, string $nim): int
    {
        if ($kelas && preg_match('/-(\d{2})-/', $kelas, $m)) {
            return 1976 + (int) $m[1];
        }

        // Cadangan: NIM 1060524xxxxx / 1605220xxx -> 2 digit tahun setelah kode prodi (5 digit)
        $tahun = (int) substr($nim, 5, 2);
        if ($tahun >= 10 && $tahun <= (int) now()->format('y')) {
            return 2000 + $tahun;
        }

        return (int) now()->year;
    }

    private function cariJudul(array $baris): array
    {
        foreach (array_slice($baris, 0, 15, true) as $posisi => $data) {
            $kolom = ['nim' => null, 'nama' => null, 'kelas' => null, 'prodi' => null];

            foreach ($data as $indeks => $judul) {
                $judul = strtolower(trim((string) $judul));

                if ($kolom['nim'] === null && str_starts_with($judul, 'nim')) {
                    $kolom['nim'] = $indeks;
                } elseif ($kolom['nama'] === null && in_array($judul, ['nama', 'nama mahasiswa', 'nama lengkap'], true)) {
                    $kolom['nama'] = $indeks;
                } elseif ($kolom['kelas'] === null && $judul === 'kelas') {
                    $kolom['kelas'] = $indeks;
                } elseif ($kolom['prodi'] === null && in_array($judul, ['program studi', 'prodi'], true)) {
                    $kolom['prodi'] = $indeks;
                }
            }

            if ($kolom['nim'] !== null && $kolom['nama'] !== null) {
                $kolom['kelas'] ??= -1;

                return [$posisi, $kolom];
            }
        }

        throw new RuntimeException('Baris judul tidak ditemukan. Pastikan ada kolom "NIM" dan "Nama".');
    }

    private function bacaCsv(string $path): array
    {
        $isi = file_get_contents($path);
        if ($isi === false) {
            throw new RuntimeException('File CSV tidak bisa dibaca.');
        }

        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi); // buang BOM
        $pemisah = substr_count(strtok($isi, "\n"), ';') > substr_count(strtok($isi, "\n"), ',') ? ';' : ',';

        $baris = [];
        foreach (preg_split('/\r\n|\n|\r/', $isi) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $baris[] = array_map('trim', str_getcsv($line, $pemisah, '"', '\\'));
        }

        return $baris;
    }
}
