<?php

namespace App\Http\Requests\Mahasiswa;

use App\Http\Requests\Concerns\ValidasiDataMahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterMahasiswaRequest extends FormRequest
{
    use ValidasiDataMahasiswa;

    public function authorize(): bool
    {
        // Pendaftaran bisa ditutup lewat REGISTRASI_MAHASISWA=false (config/prata.php)
        return (bool) config('prata.registrasi_mahasiswa');
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(redirect()->route('register'));
    }

    protected function prepareForValidation(): void
    {
        $this->rapikanDataMahasiswa();
    }

    public function rules(): array
    {
        return array_merge($this->aturanDataMahasiswa(), [
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
            'pernyataan' => ['accepted'],
            // Honeypot anti-bot: field tersembunyi, harus tetap kosong
            'website' => ['prohibited'],
        ]);
    }

    public function messages(): array
    {
        return array_merge($this->pesanDataMahasiswa(), [
            'nim.unique' => 'NIM ini sudah terdaftar. Silakan login, atau gunakan "Lupa password" jika lupa.',
            'username.unique' => 'Username ini sudah dipakai. Coba username lain, misalnya NIM Anda.',
            'pernyataan.accepted' => 'Centang pernyataan bahwa data yang Anda isi sudah benar.',
            'website.prohibited' => 'Pendaftaran tidak dapat diproses.',
        ]);
    }

    public function attributes(): array
    {
        return $this->atributDataMahasiswa();
    }
}
