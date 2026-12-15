<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Kepemilikan project sudah dicek di controller sebelum validasi dijalankan
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_proyek' => 'required|string|max:255',
            'tipe_proyek' => 'required|in:Perancangan,Analisa',
            'teknik'      => ['nullable', Rule::in(Project::TEKNIK_OPTIONS)],
            'metode'      => ['nullable', Rule::in(Project::SKILL_SET_OPTIONS)],
            'material'    => ['nullable', Rule::in(Project::MATERIAL_OPTIONS)],
            'narasi'      => 'required|string',
            'photos'      => 'nullable|array|max:' . Project::MAX_FOTO,
            'photos.*'    => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'hapus_foto'  => 'nullable|array',
            'hapus_foto.*' => 'integer',
        ];
    }

    public function messages(): array
    {
        return [
            'photos.max' => 'Maksimal ' . Project::MAX_FOTO . ' foto per proyek.',
            'photos.*.image' => 'Foto proyek harus berupa gambar.',
            'photos.*.mimes' => 'Foto proyek harus berformat JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto proyek maksimal 5 MB.',
        ];
    }
}
