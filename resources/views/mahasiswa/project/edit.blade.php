@extends('mahasiswa.layouts.app')

@section('title', 'Edit Karya')

@push('styles')
<style>
    .foto-lama { border: 1px solid var(--border); border-radius: var(--r-md); overflow: hidden; background: var(--surface); height: 100%; }
    .foto-lama img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
    .foto-lama .form-check { min-height: 32px; display: flex; align-items: center; gap: 0.35rem; }
    .foto-lama:has(input:checked) { border-color: var(--danger); }
    .foto-lama:has(input:checked) img { opacity: 0.4; }
</style>
@endpush

@section('content')
<a href="{{ route('mahasiswa.project.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke portofolio</a>

<header class="page-header">
    <span class="eyebrow mb-2">Portofolio</span>
    <h1>Edit karya</h1>
    <p>{{ $project->nama_proyek }}</p>
</header>

<div class="kartu p-4 p-lg-5">
    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.project.update', $project->project_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <label for="nama_proyek" class="form-label">Judul karya</label>
                <input type="text" class="form-control" id="nama_proyek" name="nama_proyek" value="{{ old('nama_proyek', $project->nama_proyek) }}" maxlength="255" required>
            </div>
            <div class="col-md-4">
                <label for="tipe_proyek" class="form-label">Kategori</label>
                <select class="form-select" id="tipe_proyek" name="tipe_proyek" required>
                    <option value="Perancangan" {{ old('tipe_proyek', $project->tipe_proyek) == 'Perancangan' ? 'selected' : '' }}>Perancangan (desain)</option>
                    <option value="Analisa" {{ old('tipe_proyek', $project->tipe_proyek) == 'Analisa' ? 'selected' : '' }}>Analisa (kajian)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="teknik" class="form-label">Teknik pengerjaan</label>
                <select class="form-select" id="teknik" name="teknik">
                    <option value="" {{ old('teknik', $project->teknik) ? '' : 'selected' }}>Pilih teknik</option>
                    @foreach(\App\Models\Project::TEKNIK_OPTIONS as $opsi)
                        <option value="{{ $opsi }}" {{ old('teknik', $project->teknik) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="metode" class="form-label">Metode / skill set</label>
                <select class="form-select" id="metode" name="metode">
                    <option value="" {{ old('metode', $project->metode) ? '' : 'selected' }}>Pilih skill set</option>
                    @foreach(\App\Models\Project::SKILL_SET_OPTIONS as $opsi)
                        <option value="{{ $opsi }}" {{ old('metode', $project->metode) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="material" class="form-label">Material utama</label>
                <select class="form-select" id="material" name="material">
                    <option value="" {{ old('material', $project->material) ? '' : 'selected' }}>Pilih material</option>
                    @foreach(\App\Models\Project::MATERIAL_OPTIONS as $opsi)
                        <option value="{{ $opsi }}" {{ old('material', $project->material) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <fieldset class="mb-4 pt-4 border-top">
            <legend class="form-label">Foto karya <span class="text-muted fw-normal">({{ $project->photos->count() }} dari {{ \App\Models\Project::MAX_FOTO }})</span></legend>

            @if($project->photos->isNotEmpty())
                <div class="row g-3 mb-3">
                    @foreach($project->photos as $foto)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="foto-lama">
                                <a href="{{ asset('storage/' . $foto->path) }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto {{ $loop->iteration }} {{ $project->nama_proyek }}" loading="lazy">
                                </a>
                                <div class="p-2 d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">{{ $loop->first ? 'Sampul' : 'Foto ' . $loop->iteration }}</span>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" name="hapus_foto[]" value="{{ $foto->photo_id }}" id="hapus_foto_{{ $foto->photo_id }}">
                                        <label class="form-check-label small text-danger fw-semibold" for="hapus_foto_{{ $foto->photo_id }}">Hapus</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <label for="photos" class="visually-hidden">Tambah foto baru</label>
            <input type="file" class="form-control" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
            <div class="form-text">Tambah foto baru (bisa beberapa sekaligus). JPG, PNG, atau WEBP, maks 5 MB per foto. Centang “Hapus” untuk memberi ruang foto baru.</div>
        </fieldset>

        <div class="mb-4 pt-4 border-top">
            <label for="narasi" class="form-label">Narasi karya</label>
            <textarea class="form-control" id="narasi" name="narasi" rows="6" required>{{ old('narasi', $project->narasi) }}</textarea>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pt-4 border-top">
            <a href="{{ route('mahasiswa.project.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-aksi">Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
