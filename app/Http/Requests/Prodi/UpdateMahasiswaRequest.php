<?php

namespace App\Http\Requests\Prodi;

use App\Http\Requests\Concerns\ValidasiDataMahasiswa;
use Illuminate\Foundation\Http\FormRequest;

// Admin prodi mengubah data akun mahasiswa (mis. memperbaiki salah ketik saat registrasi)
class UpdateMahasiswaRequest extends FormRequest
{
    use ValidasiDataMahasiswa;

    public function authorize(): bool
    {
        // Sudah dijaga oleh middleware role:dosen + prodi di routes/web.php
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->rapikanDataMahasiswa();
    }

    public function rules(): array
    {
        // Akun lama (dibuat sebelum ada registrasi) mungkin belum punya nomor WA,
        // angkatannya sudah lama, atau format nama/kelas/username-nya berbeda,
        // jadi aturan untuk admin dibuat lebih longgar. NIM, email & keunikan tetap dicek.
        return $this->aturanDataMahasiswa((int) $this->route('id'), waWajib: false, angkatanMinimal: 2000, formatKetat: false);
    }

    public function messages(): array
    {
        return $this->pesanDataMahasiswa();
    }

    public function attributes(): array
    {
        return $this->atributDataMahasiswa();
    }
}
