<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pendaftaran bisa ditutup lewat REGISTRASI_MAHASISWA=false (config/prata.php)
        return (bool) config('prata.registrasi_mahasiswa');
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(redirect()->route('register'));
    }

    /**
     * Rapikan input sebelum divalidasi supaya data konsisten
     * (username & email huruf kecil, kelas huruf besar, tanpa spasi berlebih).
     */
    protected function prepareForValidation(): void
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

    public function rules(): array
    {
        $tahun = (int) now()->year;

        return [
            'nama' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\\pL\\s.,'\\-]+$/u"],
            'nim' => ['required', 'digits_between:6,15', 'unique:mahasiswa,nim'],
            'angkatan' => ['required', 'integer', 'between:' . ($tahun - 10) . ',' . $tahun],
            'kelas' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9][A-Z0-9\- ]*$/'],
            'no_tlp' => ['required', 'regex:/^(\+?62|0)8\d{7,12}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:mahasiswa,email'],
            'username' => ['required', 'string', 'min:4', 'max:30', 'alpha_dash:ascii', 'unique:mahasiswa,username'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
            'pernyataan' => ['accepted'],
            // Honeypot anti-bot: field tersembunyi, harus tetap kosong
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 huruf.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, titik, koma, apostrof, atau tanda hubung.',
            'nim.digits_between' => 'NIM harus berupa angka (6–15 digit).',
            'nim.unique' => 'NIM ini sudah terdaftar. Silakan login, atau gunakan "Lupa password" jika lupa.',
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
            'username.unique' => 'Username ini sudah dipakai. Coba username lain, misalnya NIM Anda.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'pernyataan.accepted' => 'Centang pernyataan bahwa data yang Anda isi sudah benar.',
            'website.prohibited' => 'Pendaftaran tidak dapat diproses.',
        ];
    }

    public function attributes(): array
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
