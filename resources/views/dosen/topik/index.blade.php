@extends('dosen.layouts.app')

@section('title', 'Topik Interest Saya')

@push('styles')
<style>
    .riwayat { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); margin-bottom: 0.75rem; }
    .riwayat > summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem; min-height: 56px; }
    .riwayat > summary::-webkit-details-marker { display: none; }
    .riwayat > summary::after { content: "\F282"; font-family: "bootstrap-icons"; margin-left: auto; color: var(--muted); transition: transform 0.15s ease; }
    .riwayat[open] > summary::after { transform: rotate(180deg); }
    .riwayat > summary h3 { font-size: 1.1rem; margin: 0; }
    .riwayat .isi { padding: 0 1.25rem 1.25rem; border-top: 1px dashed var(--border-strong); padding-top: 1.25rem; }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow mb-2">Dosen pembimbing</span>
        <h1>Topik Interest Saya</h1>
        <p>Satu topik per periode. Mahasiswa membaca topik ini tanpa melihat namamu.</p>
    </div>
    @if($canCreate)
        <a href="{{ route('dosen.topik.create') }}" class="btn btn-aksi flex-shrink-0"><i class="bi bi-plus-lg me-1"></i> Tulis topik baru</a>
    @else
        <button class="btn btn-light flex-shrink-0" disabled title="{{ $pesanBlokir }}"><i class="bi bi-lock me-1"></i> Pembuatan topik ditutup</button>
    @endif
</header>

@if(session('error'))
    <div class="alert alert-danger mb-4 d-flex gap-2 align-items-start" role="alert"><i class="bi bi-exclamation-octagon mt-1"></i><div>{{ session('error') }}</div></div>
@endif
@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
@endif

@forelse($topiks as $topik)
    @php
        $now = \Carbon\Carbon::now();
        $isAktif = $topik->periode->is_active && $now->between($topik->periode->start_date, $topik->periode->end_date);
        $penuh = $topik->limit_applied >= $topik->limit_bimbingan;
        $antreanPenuh = $topik->reservasi_applied >= $topik->limit_reservasi;
    @endphp

    @if($isAktif)
        <article class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="kartu p-4 p-lg-5 h-100">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="chip chip-hijau"><span class="sparkle"></span> Aktif</span>
                        <span class="chip">Periode {{ $topik->periode->nama_kode ?? '-' }}</span>
                    </div>
                    <h2 class="h2 mb-4">{{ $topik->nama_topik }}</h2>

                    <section class="mb-4">
                        <h3 class="stat-label mb-2">Deskripsi</h3>
                        <div class="rich-content">{!! $topik->deskripsi_html !!}</div>
                    </section>
                    <section class="mb-4 p-3 rounded-3" style="background: var(--surface-2);">
                        <h3 class="stat-label mb-2">Persyaratan / kriteria</h3>
                        <div class="rich-content small">
                            @if($topik->requirement) {!! $topik->requirement_html !!} @else Tidak ada persyaratan khusus. @endif
                        </div>
                    </section>
                    <section class="mb-4">
                        @include('partials.topik-tags', ['topik' => $topik])
                    </section>
                    <section class="mb-4">
                        <h3 class="stat-label mb-2">Slide presentasi</h3>
                        @if($topik->file_presentasi)
                            <a href="{{ asset('storage/' . $topik->file_presentasi) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat slide ({{ strtoupper(pathinfo($topik->file_presentasi, PATHINFO_EXTENSION)) }})
                            </a>
                        @else
                            <span class="small text-muted fst-italic">Belum ada slide yang diunggah.</span>
                        @endif
                    </section>
                    <div class="pt-3 border-top">
                        <a href="{{ route('dosen.topik.edit', $topik->topik_id) }}" class="btn btn-aksi"><i class="bi bi-pencil-square me-1"></i> Edit topik ini</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <aside class="panel-tinta panel-tinta-bintang p-4 h-100 d-flex flex-column gap-4">
                    <div>
                        <span class="eyebrow mb-3">Kuota bimbingan</span>
                        @include('partials.benang', ['terisi' => $topik->limit_applied, 'total' => $topik->limit_bimbingan, 'label' => 'Mahasiswa diterima'])
                        @if($penuh)<p class="small mt-2 mb-0" style="color: var(--pink-glow);">Kuota penuh.</p>@endif
                    </div>
                    <div>
                        <span class="eyebrow mb-3">Antrean review</span>
                        @include('partials.benang', ['terisi' => $topik->reservasi_applied, 'total' => $topik->limit_reservasi, 'label' => 'Menunggu keputusan'])
                        @if($antreanPenuh)<p class="small mt-2 mb-0" style="color: var(--pink-glow);">Antrean penuh — mahasiswa baru belum bisa mengajukan.</p>@endif
                    </div>
                    <a href="{{ route('dosen.review.index') }}" class="btn btn-light mt-auto align-self-start">Buka review</a>
                </aside>
            </div>
        </article>
    @else
        @if(!isset($judulRiwayat))
            @php $judulRiwayat = true; @endphp
            <h2 class="h4 mt-5 mb-3">Riwayat topik</h2>
        @endif
        <details class="riwayat">
            <summary>
                <i class="bi bi-archive text-muted" aria-hidden="true"></i>
                <div style="min-width: 0;">
                    <h3>{{ $topik->nama_topik }}</h3>
                    <span class="small text-muted">Periode {{ $topik->periode->nama_kode ?? '-' }} · {{ $topik->limit_applied }}/{{ $topik->limit_bimbingan }} diterima</span>
                </div>
            </summary>
            <div class="isi">
                <div class="rich-content mb-3">{!! $topik->deskripsi_html !!}</div>
                @include('partials.topik-tags', ['topik' => $topik])
                <p class="small text-muted mt-3 mb-0"><i class="bi bi-lock me-1"></i> Topik periode lalu terkunci dan tidak bisa diedit.</p>
            </div>
        </details>
    @endif
@empty
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => 'tulis'])
        <h2 class="h4">Belum ada topik</h2>
        <p>Kamu belum pernah menulis topik interest. Jika periode sedang aktif, tulis topik pertamamu sekarang.</p>
        @if($canCreate)
            <a href="{{ route('dosen.topik.create') }}" class="btn btn-aksi">Tulis topik interest</a>
        @endif
    </div>
@endforelse

<div class="mt-4">
    {{ $topiks->links('pagination::bootstrap-5') }}
</div>
@endsection
