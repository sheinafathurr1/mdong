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
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Foto Proyek (maks {{ \App\Models\Project::MAX_FOTO }} foto)</label>

                @if($project->photos->isNotEmpty())
                    <div class="row g-3 mb-3">
                        @foreach($project->photos as $foto)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="border rounded-3 overflow-hidden bg-white h-100">
                                    <a href="{{ asset('storage/' . $foto->path) }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto {{ $loop->iteration }} {{ $project->nama_proyek }}" class="w-100 object-fit-cover" style="height: 120px;">
                                    </a>
                                    <div class="p-2 d-flex justify-content-between align-items-center">
                                        <span class="small text-muted">{{ $loop->first ? 'Sampul' : 'Foto ' . $loop->iteration }}</span>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" name="hapus_foto[]" value="{{ $foto->photo_id }}" id="hapus_foto_{{ $foto->photo_id }}">
                                            <label class="form-check-label small text-danger fw-medium" for="hapus_foto_{{ $foto->photo_id }}">Hapus</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <input type="file" class="form-control bg-light border-0" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                <div class="form-text small text-muted">
                    Tambah foto baru (bisa beberapa sekaligus). Format JPG, PNG, atau WEBP, maksimal 5 MB per foto &mdash; otomatis dikecilkan saat disimpan.
                    Saat ini {{ $project->photos->count() }} dari {{ \App\Models\Project::MAX_FOTO }} foto; centang "Hapus" untuk memberi ruang foto baru.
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