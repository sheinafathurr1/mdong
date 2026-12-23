{{--
    Isian topik interest (dipakai halaman buat & edit).
    Variabel: $topik (null saat membuat baru)
--}}
@php $edit = isset($topik) && $topik; @endphp

@if($errors->any())
    <div class="alert alert-danger mb-4" role="alert">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-4">
    <label for="nama_topik" class="form-label">Judul topik / fokus penelitian <span class="text-danger">*</span></label>
    <input type="text" class="form-control form-control-lg" id="nama_topik" name="nama_topik" value="{{ old('nama_topik', $edit ? $topik->nama_topik : '') }}" required maxlength="255" placeholder="Contoh: Inovasi Material Kriya Tekstil Ramah Lingkungan">
    <div class="form-text">Ringkas, maksimal 7 kata.</div>
</div>

<div class="mb-4">
    <label class="form-label" for="deskripsi">Deskripsi topik <span class="text-danger">*</span></label>
    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required data-rich-text data-required="1" data-placeholder="Arah penelitian, output yang diharapkan, dan ruang lingkup topik ini.">{{ old('deskripsi', $edit ? $topik->deskripsi : '') }}</textarea>
    <div class="form-text">Gunakan toolbar untuk poin, numbering, dan paragraf.</div>
</div>

<div class="mb-4">
    <label class="form-label" for="requirement">Persyaratan khusus <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea class="form-control" id="requirement" name="requirement" rows="3" data-rich-text data-placeholder="Contoh: menguasai software 3D, pernah membuat karya eco print, dsb.">{{ old('requirement', $edit ? $topik->requirement : '') }}</textarea>
    <div class="form-text">Kosongkan jika topik terbuka untuk semua mahasiswa.</div>
</div>

@include('dosen.topik._pilihan-teknik', [
    'teknikTerpilih' => old('teknik', $edit ? ($topik->teknik ?? []) : []),
    'metodeTerpilih' => old('metode', $edit ? ($topik->metode ?? []) : []),
])

<div class="mb-4">
    <label class="form-label" for="file_presentasi">Slide presentasi <span class="text-muted fw-normal">(opsional)</span></label>
    @if($edit && $topik->file_presentasi)
        <div class="d-flex flex-wrap align-items-center gap-3 rounded-3 border p-3 mb-2" style="background: var(--surface-2);">
            <i class="bi bi-file-earmark-slides fs-4"></i>
            <a href="{{ asset('storage/' . $topik->file_presentasi) }}" target="_blank" rel="noopener noreferrer" class="fw-bold">Lihat slide saat ini</a>
            <div class="form-check ms-auto mb-0">
                <input class="form-check-input" type="checkbox" name="hapus_file_presentasi" value="1" id="hapus_file_presentasi">
                <label class="form-check-label small text-danger fw-semibold" for="hapus_file_presentasi">Hapus slide</label>
            </div>
        </div>
    @endif
    <input type="file" class="form-control" id="file_presentasi" name="file_presentasi" accept=".pdf,.ppt,.pptx">
    <div class="form-text">
        PDF, PPT, atau PPTX, maks 10 MB. {{ $edit && $topik->file_presentasi ? 'File baru menggantikan slide lama.' : '' }}
        Jangan cantumkan nama atau identitasmu — mahasiswa memilih lewat <em>blind matching</em>.
    </div>
</div>

<div class="mb-4 pb-4 border-bottom">
    <label class="form-label" for="limit_bimbingan">Kuota bimbingan <span class="text-danger">*</span></label>
    <div class="d-flex align-items-center gap-3">
        <input type="number" class="form-control form-control-lg text-center fw-bold tabular" id="limit_bimbingan" name="limit_bimbingan" style="max-width: 120px;"
               min="{{ $edit && $topik->limit_applied > 0 ? $topik->limit_applied : 1 }}" value="{{ old('limit_bimbingan', $edit ? $topik->limit_bimbingan : 5) }}" required>
        <span class="text-muted">mahasiswa per periode</span>
    </div>
    @if($edit)
        <div class="form-text">Tidak bisa lebih kecil dari jumlah mahasiswa yang sudah diterima ({{ $topik->limit_applied }} orang).</div>
    @endif
</div>
