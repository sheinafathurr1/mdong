<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

/**
 * Aturan validasi data akun mahasiswa yang dipakai bersama oleh
 * form registrasi mandiri dan form edit akun oleh admin prodi.
 */
trait ValidasiDataMahasiswa
{
    /**
     * Rapikan input supaya data konsisten: username & email huruf kecil,
     * kelas huruf besar, tanpa spasi berlebih, nomor WA tanpa spasi/strip.
     */
    protected function rapikanDataMahasiswa(): void
    {
        $this->merge([
            'nama' => trim(preg_replace('/\s+/u', ' ', (string) $this->input('nama'))),
            'nim' => preg_replace('/\s+/', '', (string) $this->input('nim')),
            'username' => strtolower(trim((string) $this->input('username'))),
            'email' => strtolower(trim((string) $this->input('email'))),
            'kelas' => strtoupper(trim(preg_replace('/\s+/', ' ', (string) $this->input('kelas')))),
            'no_tlp' => preg_replace('/[\s\-().]/', '', (string) $this->input('no_tlp')),
        ]);
    }

    /**
     * @param  int|null  $abaikanId  mahasiswa_id yang dikecualikan dari cek unik (saat edit)
     * @param  bool  $waWajib  nomor WhatsApp wajib diisi atau boleh kosong
     * @param  int|null  $angkatanMinimal  tahun angkatan paling lama (default 10 tahun ke belakang)
     * @param  bool  $formatKetat  true untuk registrasi mandiri (format nama/kelas/username dibatasi);
     *                             false untuk admin, supaya akun lama yang formatnya berbeda tetap bisa diedit
     */
    protected function aturanDataMahasiswa(?int $abaikanId = null, bool $waWajib = true, ?int $angkatanMinimal = null, bool $formatKetat = true): array
    {
        $tahun = (int) now()->year;
        $angkatanMinimal ??= $tahun - 10;
        $unik = fn (string $kolom) => Rule::unique('mahasiswa', $kolom)->ignore($abaikanId, 'mahasiswa_id');

        $aturan = [
            'nama' => ['required', 'string', 'min:3', 'max:100'],
            'nim' => ['required', 'digits_between:6,15', $unik('nim')],
            'angkatan' => ['required', 'integer', 'between:' . $angkatanMinimal . ',' . $tahun],
            'kelas' => ['required', 'string', 'max:20'],
            'no_tlp' => [$waWajib ? 'required' : 'nullable', 'regex:/^(\+?62|0)8\d{7,12}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', $unik('email')],
            'username' => ['required', 'string', $unik('username')],
        ];

        if ($formatKetat) {
            $aturan['nama'][] = "regex:/^[\\pL\\s.,'\\-]+$/u";
            $aturan['kelas'][] = 'regex:/^[A-Z0-9][A-Z0-9\- ]*$/';
            array_push($aturan['username'], 'min:4', 'max:30', 'alpha_dash:ascii');
        } else {
            // Tetap tanpa spasi karena username dipakai untuk login
            array_push($aturan['username'], 'min:3', 'max:50', 'regex:/^\S+$/');
        }

        return $aturan;
    }

    protected function pesanDataMahasiswa(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 huruf.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, titik, koma, apostrof, atau tanda hubung.',
            'nim.digits_between' => 'NIM harus berupa angka (6–15 digit).',
            'nim.unique' => 'NIM ini sudah dipakai akun lain.',
            'angkatan.integer' => 'Pilih tahun angkatan yang valid.',
            'angkatan.between' => 'Pilih tahun angkatan yang valid.',
            'kelas.max' => 'Kelas maksimal 20 karakter.',
            'kelas.regex' => 'Format kelas tidak valid. Contoh: KR-46-01.',
            'no_tlp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.max' => 'Username maksimal 30 karakter.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, tanda hubung (-), atau garis bawah (_), tanpa spasi.',
            'username.regex' => 'Username tidak boleh mengandung spasi.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }

    protected function atributDataMahasiswa(): array
    {
        return [
            'nama' => 'nama lengkap',
            'nim' => 'NIM',
            'angkatan' => 'angkatan',
            'kelas' => 'kelas',
            'no_tlp' => 'nomor WhatsApp',
            'email' => 'email',
            'username' => 'username',
            'password' => 'password',
        ];
    }
}
