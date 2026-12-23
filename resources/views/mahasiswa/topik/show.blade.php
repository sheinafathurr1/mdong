@extends('mahasiswa.layouts.app')

@section('title', 'Detail Topik')

@section('content')
@php $sisa = $topik->limit_bimbingan - $topik->limit_applied; @endphp

<a href="{{ route('mahasiswa.topik.index') }}" class="btn-kembali">
    <i class="bi bi-arrow-left"></i> Kembali ke daftar topik
</a>

@if(session('error'))
    <div class="alert alert-danger mb-4 d-flex align-items-start gap-2" role="alert">
        <i class="bi bi-exclamation-octagon mt-1"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <article class="kartu p-4 p-lg-5">
            <span class="eyebrow mb-2">Topik interest</span>
            <h1 class="mb-4" style="font-size: clamp(1.7rem, 1.3rem + 1.2vw, 2.4rem);">{{ $topik->nama_topik }}</h1>

            <section class="mb-4">
                <h2 class="stat-label mb-2">Deskripsi</h2>
                <div class="rich-content">{!! $topik->deskripsi_html !!}</div>
            </section>

            <section class="mb-4 p-3 p-md-4 rounded-3" style="background: var(--surface-2);">
                <h2 class="stat-label mb-2">Persyaratan / kriteria</h2>
                <div class="rich-content">
                    @if($topik->requirement)
                        {!! $topik->requirement_html !!}
                    @else
                        Tidak ada persyaratan khusus untuk topik ini.
                    @endif
                </div>
            </section>

            <section class="mb-4">
                @include('partials.topik-tags', ['topik' => $topik])
            </section>

            @if($topik->file_presentasi)
                <section>
                    <h2 class="stat-label mb-2">Slide presentasi</h2>
                    <a href="{{ asset('storage/' . $topik->file_presentasi) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark">
                        <i class="bi bi-file-earmark-slides me-2"></i>Lihat Slide Presentasi ({{ strtoupper(pathinfo($topik->file_presentasi, PATHINFO_EXTENSION)) }})
                    </a>
                </section>
            @endif
        </article>
    </div>

    <div class="col-lg-4">
        <aside class="kartu position-sticky" style="top: 88px;" aria-label="Kuota dan pengajuan">
            @include('partials.benang', ['terisi' => $topik->limit_applied, 'total' => $topik->limit_bimbingan, 'label' => 'Kuota bimbingan terisi'])

            <dl class="row small mt-3 mb-4 g-0">
                <dt class="col-7 text-muted fw-normal">Slot tersedia</dt>
                <dd class="col-5 text-end fw-bold mb-1 {{ $sisa > 0 ? 'text-success' : 'text-danger' }}">{{ max($sisa, 0) }} mahasiswa</dd>
                <dt class="col-7 text-muted fw-normal">Antrean review</dt>
                <dd class="col-5 text-end fw-bold mb-0 {{ $reservasiPenuh ? 'text-danger' : '' }}">{{ $topik->reservasi_applied }} / {{ $topik->limit_reservasi }}</dd>
            </dl>

            @if($hasApplication)
                <div class="segel">
                    <span class="segel-lilin" aria-hidden="true"><i class="bi bi-lock"></i></span>
                    <div><strong>Pengajuan terkunci</strong><p>Kamu sudah punya pengajuan aktif, jadi belum bisa mengajukan ke topik lain.</p></div>
                </div>
            @elseif($isRejectedFromThisTopic)
                <div class="alert alert-danger small mb-3">
                    Portofoliomu sebelumnya dinilai belum sesuai kriteria topik ini, jadi tidak bisa mengajukan ulang ke topik yang sama.
                </div>
                <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-outline-danger w-100">Cari topik lain</a>
            @elseif(!$hasPortofolio)
                <div class="alert alert-warning small mb-3">
                    Portofolio masih kosong. Isi minimal 1 karya sebelum mengajukan.
                </div>
                <a href="{{ route('mahasiswa.project.create') }}" class="btn btn-aksi w-100">Isi portofolio sekarang</a>
            @elseif($sisa <= 0)
                <div class="alert alert-danger small mb-0">Kuota topik ini sudah penuh.</div>
            @elseif($reservasiPenuh)
                <div class="alert alert-danger small mb-0">Antrean review topik ini penuh. Cari topik lain atau coba lagi nanti.</div>
            @else
                <form action="{{ route('mahasiswa.topik.apply', $topik->topik_id) }}" method="POST" onsubmit="return confirmSubmit(this, { title: 'Ajukan diri ke topik ini?', message: 'Portofoliomu dikirim ke dosen pemilik topik untuk direview. Selama direview, kamu tidak bisa mengajukan ke topik lain.', confirmText: 'Ya, ajukan', confirmClass: 'btn-aksi', icon: 'bi-send-check', iconWrapClass: 'bg-success-subtle text-success' })">
                    @csrf
                    <button type="submit" class="btn btn-aksi btn-lg w-100">Ajukan ke topik ini</button>
                </form>
                <p class="form-text mt-2 mb-0">Portofolio dan profilmu dibaca dosen pemilik topik. Satu pengajuan aktif dalam satu waktu.</p>
            @endif
        </aside>
    </div>
</div>
@endsection
