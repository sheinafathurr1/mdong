@extends('mahasiswa.layouts.app')

@section('title', 'Edit Proyek')

@section('content')
<div class="mb-4">
    <a href="{{ route('mahasiswa.project.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
    <h3 class="fw-bold text-dark">Edit Rincian Proyek</h3>
    <p class="text-muted small">Perbarui informasi karya Anda untuk hasil review yang lebih baik.</p>
</div>

<div class="card border border-light-subtle shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        @if($errors->any())
            <div class="alert alert-danger bg-danger-subtle border-danger border-2 p-3 rounded-4 mb-4">
                <ul class="mb-0 ps-3 small fw-medium text-danger-emphasis">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.project.update', $project->project_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4 mb-4">
                <div class="col-md-8">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Nama Proyek</label>
                    <input type="text" class="form-control form-control-lg bg-light border-0" name="nama_proyek" value="{{ old('nama_proyek', $project->nama_proyek) }}" required>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Tipe Proyek</label>
                    <select class="form-select form-select-lg bg-light border-0" name="tipe_proyek" required>
                        <option value="Perancangan" {{ $project->tipe_proyek == 'Perancangan' ? 'selected' : '' }}>Perancangan</option>
                        <option value="Analisa" {{ $project->tipe_proyek == 'Analisa' ? 'selected' : '' }}>Analisa</option>
                    </select>
                </div>
            </div>

            <div class="row g-4 mb-4 border-top pt-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Teknik</label>
                    <select class="form-select bg-light border-0" name="teknik">
                        <option value="" {{ old('teknik', $project->teknik) ? '' : 'selected' }}>Pilih Teknik...</option>
                        @foreach(\App\Models\Project::TEKNIK_OPTIONS as $opsi)
                            <option value="{{ $opsi }}" {{ old('teknik', $project->teknik) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Metode / Skill Set</label>
                    <select class="form-select bg-light border-0" name="metode">
                        <option value="" {{ old('metode', $project->metode) ? '' : 'selected' }}>Pilih Skill Set...</option>
                        @foreach(\App\Models\Project::SKILL_SET_OPTIONS as $opsi)
                            <option value="{{ $opsi }}" {{ old('metode', $project->metode) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Material</label>
                    <select class="form-select bg-light border-0" name="material">
                        <option value="" {{ old('material', $project->material) ? '' : 'selected' }}>Pilih Material...</option>
                        @foreach(\App\Models\Project::MATERIAL_OPTIONS as $opsi)
                            <option value="{{ $opsi }}" {{ old('material', $project->material) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4 border-top pt-4">
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Foto Thumbnail Proyek (Opsional)</label>
                <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center">
                    @if($project->thumbnail_path)
                        <img src="{{ asset('storage/' . $project->thumbnail_path) }}" alt="Thumbnail {{ $project->nama_proyek }}" class="rounded-3 border object-fit-cover" style="width: 160px; height: 110px;">
                    @endif
                    <div class="flex-grow-1">
                        <input type="file" class="form-control bg-light border-0" name="thumbnail" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text small text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB.{{ $project->thumbnail_path ? ' Mengunggah foto baru akan menggantikan thumbnail lama.' : '' }}</div>
                        @if($project->thumbnail_path)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_thumbnail" value="1" id="hapus_thumbnail">
                                <label class="form-check-label small text-danger fw-medium" for="hapus_thumbnail">Hapus thumbnail</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mb-4 border-top pt-4">
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Narasi / Penjelasan Proyek</label>
                <textarea class="form-control bg-light border-0" name="narasi" rows="6" required>{{ old('narasi', $project->narasi) }}</textarea>
            </div>

            <div class="text-end border-top pt-4">
                <button type="submit" class="btn btn-dark px-5 py-2 fw-bold rounded-pill shadow">
                    <i class="bi bi-check-lg me-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection