@extends('dosen.layouts.app')

@section('title', 'Edit Topik Interest')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        
        <div class="mb-5 text-center">
            <a href="{{ route('dosen.topik.index') }}" class="text-decoration-none text-muted mb-3 d-inline-block hover-translate-x">
                <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
            </a>
            <h2 class="fw-extrabold text-dark mb-2">Edit Topik Interest</h2>
            <p class="text-muted">Perbarui rincian atau sesuaikan kuota bimbingan Anda.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
            <div class="bg-light border-bottom p-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-calendar-check fs-4 text-muted"></i>
                    <div>
                        <div class="small text-uppercase tracking-wide fw-bold text-muted" style="font-size: 0.7rem;">Periode</div>
                        <div class="fw-bold text-dark">{{ $topik->periode->nama_kode ?? '-' }}</div>
                    </div>
                </div>
            </div>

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

                <form action="{{ route('dosen.topik.update', $topik->topik_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Judul Topik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" name="nama_topik" value="{{ old('nama_topik', $topik->nama_topik) }}" required>
                        <div class="form-text mt-2 small text-muted"><i class="bi bi-info-circle me-1"></i> Maksimal penamaan untuk judul topik 7 kata</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Deskripsi Topik <span class="text-danger">*</span></label>
                        <textarea class="form-control bg-light border-0" name="deskripsi" rows="5" required data-rich-text data-required="1">{{ old('deskripsi', $topik->deskripsi) }}</textarea>
                        <div class="form-text mt-2 small text-muted"><i class="bi bi-info-circle me-1"></i> Gunakan toolbar untuk membuat poin, numbering, dan paragraf.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Syarat Khusus (Opsional)</label>
                        <textarea class="form-control bg-light border-0" name="requirement" rows="3" data-rich-text>{{ old('requirement', $topik->requirement) }}</textarea>
                    </div>

                    @include('dosen.topik._pilihan-teknik', ['teknikTerpilih' => old('teknik', $topik->teknik ?? []), 'metodeTerpilih' => old('metode', $topik->metode ?? [])])

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Slide Presentasi Topik (Opsional)</label>
                        @if($topik->file_presentasi)
                            <div class="d-flex flex-wrap align-items-center gap-3 bg-light rounded-3 border p-3 mb-2">
                                <i class="bi bi-file-earmark-slides-fill fs-4 text-dark"></i>
                                <a href="{{ asset('storage/' . $topik->file_presentasi) }}" target="_blank" rel="noopener noreferrer" class="fw-bold text-decoration-none">Lihat slide saat ini</a>
                                <div class="form-check ms-auto mb-0">
                                    <input class="form-check-input" type="checkbox" name="hapus_file_presentasi" value="1" id="hapus_file_presentasi">
                                    <label class="form-check-label small text-danger fw-medium" for="hapus_file_presentasi">Hapus slide</label>
                                </div>
                            </div>
                        @endif
                        <input type="file" class="form-control bg-light border-0" name="file_presentasi" accept=".pdf,.ppt,.pptx">
                        <div class="form-text mt-2 small text-muted"><i class="bi bi-info-circle me-1"></i> Format PDF, PPT, atau PPTX, maksimal 10 MB. {{ $topik->file_presentasi ? 'Mengunggah file baru akan menggantikan slide lama.' : '' }} Pastikan slide tidak mencantumkan nama/identitas Anda karena sistem memakai <em>blind matching</em>.</div>
                    </div>

                    <div class="mb-5 pb-4 border-bottom">
                        <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Target Kuota Bimbingan <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="number" class="form-control form-control-lg bg-light border-0 text-center fw-bold" name="limit_bimbingan" style="max-width: 120px;" min="{{ $topik->limit_applied > 0 ? $topik->limit_applied : 1 }}" value="{{ old('limit_bimbingan', $topik->limit_bimbingan) }}" required>
                            <span class="text-muted fw-medium">Mahasiswa per periode</span>
                        </div>
                        <div class="form-text mt-2 small text-muted"><i class="bi bi-info-circle me-1"></i> Limit bimbingan tidak bisa diatur lebih kecil dari jumlah mahasiswa yang sudah Anda setujui ({{ $topik->limit_applied }} orang).</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg fw-bold rounded-pill shadow">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    @include('partials.rich-editor')
@endpush
