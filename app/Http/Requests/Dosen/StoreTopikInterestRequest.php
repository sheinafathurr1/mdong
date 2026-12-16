<?php

namespace App\Http\Requests\Dosen;

use App\Models\Project;
use App\Support\RichText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTopikInterestRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Sudah dijaga oleh middleware role:dosen di routes/web.php
        return true;
    }

    // Bersihkan HTML dari editor rich text sebelum divalidasi & disimpan
    protected function prepareForValidation(): void
    {
        $this->merge([
            'deskripsi' => RichText::sanitize($this->input('deskripsi')),
            'requirement' => RichText::sanitize($this->input('requirement')),
        ]);
    }

    public function rules(): array
    {
        return [
            'periode_id' => 'required|exists:periode,periode_id',
            'nama_topik' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:20000',
            'requirement' => 'nullable|string|max:20000',
            'teknik' => 'nullable|array',
            'teknik.*' => ['distinct', Rule::in(Project::TEKNIK_OPTIONS)],
            'metode' => 'nullable|array',
            'metode.*' => ['distinct', Rule::in(Project::SKILL_SET_OPTIONS)],
            'limit_bimbingan' => 'required|integer|min:1',
            'file_presentasi' => 'nullable|file|extensions:pdf,ppt,pptx|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'deskripsi.required' => 'Deskripsi topik wajib diisi.',
            'file_presentasi.extensions' => 'File presentasi harus berformat PDF, PPT, atau PPTX.',
            'file_presentasi.max' => 'Ukuran file presentasi maksimal 10 MB.',
        ];
    }
}
