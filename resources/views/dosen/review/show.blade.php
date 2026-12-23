@extends('dosen.layouts.app')

@section('title', 'Tinjau Portofolio')

@push('styles')
<style>
    .lembar-karya { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); overflow: hidden; margin-bottom: 1.5rem; }
    .lembar-karya header { display: flex; align-items: baseline; gap: 0.85rem; padding: 1.25rem 1.5rem; border-bottom: 1px dashed var(--border-strong); }
    .lembar-karya header .no { font-family: var(--font-display); font-size: 1.6rem; color: var(--lav-ink); line-height: 1; }
    .lembar-karya header h3 { font-size: 1.3rem; margin: 0; flex: 1; min-width: 0; }
    .galeri { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; padding: 1rem; background: var(--surface-2); }
    .galeri a:first-child { grid-column: 1 / -1; }
    .galeri img { width: 100%; height: 110px; object-fit: cover; border-radius: var(--r-sm); display: block; }
    .galeri a:first-child img { height: 340px; }
    .galeri a:focus-visible { outline: 3px solid var(--green); outline-offset: 2px; border-radius: var(--r-sm); }
    .lembar-karya .isi { padding: 1.5rem; }
    .lembar-karya dl { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin: 0 0 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border); }
    .lembar-karya dt { font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); font-weight: 700; margin-bottom: 0.2rem; }
    .lembar-karya dd { margin: 0; font-weight: 600; }
    .lembar-karya .narasi { line-height: 1.75; max-width: 70ch; white-space: pre-line; }
    @media (max-width: 575.98px) {
        .galeri { grid-template-columns: repeat(2, 1fr); }
        .galeri a:first-child img { height: 220px; }
        .lembar-karya dl { grid-template-columns: 1fr; }
    }
    .profil-dl { display: grid; gap: 0.9rem; margin: 0; }
    .profil-dl dt { font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); font-weight: 700; }
    .profil-dl dd { margin: 0; font-weight: 600; overflow-wrap: anywhere; }
    .link-portofolio-host { color: var(--ink-muted); overflow-wrap: anywhere; }
    @media (max-width: 575.98px) { .aksi-profil .btn { min-height: 44px; display: inline-flex; align-items: center; } }
</style>
@endpush

@section('content')
@php $mhs = $application->mahasiswa; @endphp

<a href="{{ route('dosen.review.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke antrean</a>

@if(session('error'))
    <div class="alert alert-danger mb-4 d-flex gap-2 align-items-start" role="alert"><i class="bi bi-exclamation-triangle mt-1"></i><div>{{ session('error') }}</div></div>
@endif

<div class="row g-4">
    <div class="col-lg-4 order-lg-2">
        <aside class="panel-tinta panel-tinta-bintang p-4 position-sticky" style="top: 96px;">
            <div class="text-center mb-4">
                @if($mhs->visual_path)
                    <img src="{{ asset('storage/' . $mhs->visual_path) }}" alt="Foto profil {{ $mhs->nama }}" class="rounded-circle object-fit-cover mb-3" width="88" height="88" style="border: 3px solid var(--ink-3);">
                @else
                    <span class="avatar-huruf mx-auto mb-3" style="width: 88px; height: 88px; font-size: 2.2rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($mhs->nama, 0, 1)) }}</span>
                @endif
                <h2 class="h4 mb-1">{{ $mhs->nama }}</h2>
                <p class="small mb-3 tabular" style="color: var(--ink-muted);">{{ $mhs->nim }} · {{ $mhs->program_studi }}</p>
                @php
                    // Link dari profil mahasiswa (kolom "Media sosial / LinkedIn"); hanya http/https yang dijadikan tautan.
                    $linkPortofolio = $mhs->url_sosmed && preg_match('#^https?://#i', $mhs->url_sosmed) ? $mhs->url_sosmed : null;
                    $hostPortofolio = $linkPortofolio ? preg_replace('/^www\./i', '', (string) parse_url($linkPortofolio, PHP_URL_HOST)) : null;
                @endphp
                <div class="aksi-profil d-flex flex-wrap justify-content-center gap-2">
                    @if($linkPortofolio)
                        <a href="{{ $linkPortofolio }}" target="_blank" rel="noopener noreferrer" class="btn btn-aksi btn-sm" title="Buka {{ $linkPortofolio }} di tab baru">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka portofolio
                        </a>
                    @endif
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#profilModal">
                        <i class="bi bi-person-vcard me-1"></i> Lihat profil
                    </button>
                </div>
                @if($linkPortofolio)
                    <p class="link-portofolio-host small mt-2 mb-0">{{ $hostPortofolio ?: $linkPortofolio }}</p>
                @else
                    <p class="small mt-2 mb-0" style="color: var(--ink-muted);">Mahasiswa belum menambahkan link di profilnya.</p>
                @endif
            </div>

            <div class="pt-4" style="border-top: 1px solid var(--ink-3);">
                <span class="eyebrow mb-3">Keputusan review</span>
                <p class="small mb-3" style="color: var(--ink-muted);">Topik: <span style="color: var(--ink-text);">{{ $application->topik->nama_topik }}</span></p>

                @if($application->status === 'APPLIED')
                    <form action="{{ route('dosen.review.update', $application->application_id) }}" method="POST" class="d-grid gap-2">
                        @csrf
                        @method('PUT')
                        <button type="submit" name="status" value="APPROVED" class="btn btn-aksi btn-lg" onclick="return confirmSubmit(this, { title: 'Terima mahasiswa ini?', message: 'Mahasiswa ini resmi menjadi bimbinganmu dan kuota bimbingan berkurang 1. Keputusan tidak bisa dibatalkan.', confirmText: 'Ya, terima', confirmClass: 'btn-aksi', icon: 'bi-check-circle', iconWrapClass: 'bg-success-subtle text-success' })">
                            <i class="bi bi-check2-circle me-1"></i> Terima
                        </button>
                        <button type="submit" name="status" value="REJECTED" class="btn btn-outline-danger" style="--bs-btn-color: #f2a7a2; --bs-btn-border-color: #6b3532; --bs-btn-hover-bg: var(--danger); --bs-btn-hover-color: #fff;" onclick="return confirmSubmit(this, { title: 'Tolak pengajuan ini?', message: 'Mahasiswa diberi tahu dan bisa mengajukan diri ke topik lain.', confirmText: 'Ya, tolak', icon: 'bi-x-circle' })">
                            Tolak
                        </button>
                    </form>
                @else
                    <span class="chip {{ $application->status === 'REJECTED' ? 'chip-pink' : 'chip-hijau' }}">
                        {{ $application->status === 'REJECTED' ? 'Ditolak' : 'Diterima' }}
                    </span>
                    <p class="small mt-3 mb-0" style="color: var(--ink-muted);">Diputuskan pada {{ \Carbon\Carbon::parse($application->tanggal_response)->locale('id')->translatedFormat('d M Y') }}.</p>
                @endif
            </div>
        </aside>
    </div>

    <div class="col-lg-8 order-lg-1">
        <header class="mb-4">
            <span class="eyebrow mb-2">Portofolio karya</span>
            <h1 class="h2 mb-0">{{ $mhs->projects->count() }} karya diunggah</h1>
        </header>

        @if($mhs->projects->isEmpty())
            <div class="kosong-state">
                @include('partials.ilustrasi-kosong', ['varian' => 'karya'])
                <h2 class="h4">Portofolio kosong</h2>
                <p>Mahasiswa ini belum mengunggah karya apa pun.</p>
            </div>
        @else
            @foreach($mhs->projects as $index => $proj)
                <article class="lembar-karya">
                    <header>
                        <span class="no">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $proj->nama_proyek }}</h3>
                        <span class="chip {{ $proj->tipe_proyek === 'Perancangan' ? 'chip-pink' : 'chip-lav' }}">{{ $proj->tipe_proyek }}</span>
                    </header>

                    @if($proj->photos->isNotEmpty())
                        <div class="galeri">
                            @foreach($proj->photos as $foto)
                                <a href="{{ asset('storage/' . $foto->path) }}" target="_blank" rel="noopener noreferrer" title="Buka foto ukuran penuh">
                                    <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto {{ $loop->iteration }} karya {{ $proj->nama_proyek }}" loading="lazy" decoding="async">
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="isi">
                        <dl>
                            <div><dt>Teknik</dt><dd>{{ $proj->teknik ?: '-' }}</dd></div>
                            <div><dt>Metode / Skill Set</dt><dd>{{ $proj->metode ?: '-' }}</dd></div>
                            <div><dt>Material</dt><dd>{{ $proj->material ?: '-' }}</dd></div>
                        </dl>
                        <div class="stat-label mb-2">Narasi karya</div>
                        <p class="narasi mb-0">{{ $proj->narasi }}</p>
                    </div>
                </article>
            @endforeach
        @endif
    </div>
</div>

<div class="modal fade" id="profilModal" tabindex="-1" aria-labelledby="profilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title font-display fs-4" id="profilModalLabel">Profil mahasiswa</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="text-center mb-3">
                            @if($mhs->visual_path)
                                <img src="{{ asset('storage/' . $mhs->visual_path) }}" alt="Foto profil {{ $mhs->nama }}" class="rounded-circle object-fit-cover mb-3" width="110" height="110">
                            @else
                                <span class="avatar-huruf mx-auto mb-3" style="width: 110px; height: 110px; font-size: 2.6rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($mhs->nama, 0, 1)) }}</span>
                            @endif
                            <div class="fw-bold fs-5">{{ $mhs->nama }}</div>
                            <div class="text-muted tabular">{{ $mhs->nim }}</div>
                        </div>
                        <dl class="profil-dl p-3 rounded-3" style="background: var(--surface-2);">
                            <div><dt>Program studi</dt><dd>{{ $mhs->program_studi }}</dd></div>
                            <div><dt>Angkatan</dt><dd>{{ $mhs->angkatan }}</dd></div>
                            <div><dt>Kelas</dt><dd>{{ $mhs->kelas ?? 'Belum diatur' }}</dd></div>
                        </dl>
                    </div>
                    <div class="col-md-7">
                        <h3 class="h5 mb-3">Kontak & akun</h3>
                        <dl class="profil-dl">
                            <div><dt>Email</dt><dd>{{ \App\Support\ImportMahasiswa::pakaiEmailSementara($mhs->email) ? 'Belum diisi' : $mhs->email }}</dd></div>
                            <div><dt>Username</dt><dd>{{ $mhs->username }}</dd></div>
                            <div><dt>Nomor WhatsApp</dt><dd>{{ $mhs->no_tlp ?? 'Belum diisi' }}</dd></div>
                            <div>
                                <dt>Media sosial / LinkedIn</dt>
                                <dd>
                                    @if($linkPortofolio)
                                        <a href="{{ $linkPortofolio }}" target="_blank" rel="noopener noreferrer">{{ $hostPortofolio ?: 'Buka tautan' }} <i class="bi bi-box-arrow-up-right small"></i></a>
                                    @else
                                        <span class="text-muted fst-italic fw-normal">Belum ditambahkan</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
