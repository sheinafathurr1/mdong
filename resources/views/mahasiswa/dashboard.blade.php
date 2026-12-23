@extends('mahasiswa.layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .aturan { counter-reset: aturan; list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
    .aturan li { counter-increment: aturan; padding-top: 0.9rem; border-top: 1px solid var(--border); font-size: 0.9rem; color: var(--muted); }
    .aturan li::before { content: counter(aturan, upper-roman) "."; display: block; font-family: var(--font-display); font-size: 1.5rem; color: var(--pink); margin-bottom: 0.35rem; }
    .aturan strong { display: block; color: var(--text); margin-bottom: 0.15rem; }
    @media (max-width: 991.98px) { .aturan { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575.98px) { .aturan { grid-template-columns: 1fr; gap: 0.9rem; } }
</style>
@endpush

@section('content')
@php
    $namaDepan = explode(' ', trim($user->nama))[0];
    $status = $latestApp->status ?? null;
    $punyaKarya = $projectCount > 0;
    $tglAjukan = $latestApp && $latestApp->tanggal_submit ? \Carbon\Carbon::parse($latestApp->tanggal_submit)->locale('id')->translatedFormat('d M Y') : null;

    $langkah = [
        ['nama' => 'Portofolio', 'ket' => $punyaKarya ? $projectCount . ' karya' : 'Belum ada karya', 'state' => $punyaKarya ? 'selesai' : 'aktif'],
        ['nama' => 'Diajukan', 'ket' => $tglAjukan ?? 'Pilih 1 topik', 'state' => $latestApp ? 'selesai' : ($punyaKarya ? 'aktif' : 'menunggu')],
        ['nama' => 'Direview', 'ket' => $status === 'APPLIED' ? 'Sedang ditinjau' : ($status === 'REJECTED' ? 'Belum lolos' : 'Oleh dosen'), 'state' => match ($status) { 'APPLIED' => 'aktif', 'APPROVED' => 'selesai', 'REJECTED' => 'gagal', default => 'menunggu' }],
        ['nama' => 'Diterima', 'ket' => $status === 'APPROVED' ? 'Siap bimbingan' : 'Pembimbing ditetapkan', 'state' => $status === 'APPROVED' ? 'selesai' : 'menunggu'],
    ];
@endphp

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex align-items-start gap-2" role="status">
        <i class="bi bi-check-circle mt-1"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<header class="page-header">
    <span class="eyebrow mb-2">Portal Mahasiswa</span>
    <h1>Halo, {{ $namaDepan }}.</h1>
    <p>Satu portofolio, satu topik, satu pembimbing. Ikuti jejak mantranya dari kiri ke kanan.</p>
</header>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <section class="kartu h-100" aria-labelledby="judul-jejak">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                <div>
                    <div class="stat-label mb-1">Jejak Pra-TA</div>
                    <h2 id="judul-jejak" class="h3 mb-0">
                        @if(!$punyaKarya && !$latestApp) Mulai dari portofolio
                        @elseif(!$latestApp) Saatnya memilih topik
                        @elseif($status === 'APPLIED') Pengajuanmu sedang direview
                        @elseif($status === 'APPROVED') Selamat, kamu diterima
                        @else Pengajuan belum diterima
                        @endif
                    </h2>
                </div>
                @if($latestApp)
                    <a href="{{ route('mahasiswa.application.status') }}" class="btn btn-light btn-sm">Detail status</a>
                @endif
            </div>

            @include('partials.mantra', ['langkah' => $langkah, 'label' => 'Tahapan Pra-TA'])

            <div class="mt-4 pt-4 border-top d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
                <p class="mb-0 text-muted" style="max-width: 56ch;">
                    @if(!$punyaKarya && !$latestApp)
                        Unggah minimal satu karya perancangan atau analisis. Portofolio inilah yang dibaca dosen saat menilai pengajuanmu.
                    @elseif(!$latestApp)
                        Portofolio siap. Jelajahi topik interest dosen dan ajukan diri ke satu topik yang paling cocok.
                    @elseif($status === 'APPLIED')
                        Portofoliomu untuk <strong class="text-body">“{{ $latestApp->topik->nama_topik }}”</strong> sedang dibaca dosen. Hasilnya muncul di sini begitu diputuskan.
                    @elseif($status === 'APPROVED')
                        Kamu resmi masuk topik <strong class="text-body">“{{ $latestApp->topik->nama_topik }}”</strong>. Gabung grup bimbingan dari halaman status untuk mulai.
                    @else
                        Topik <strong class="text-body">“{{ $latestApp->topik->nama_topik }}”</strong> belum menerimamu. Masih ada topik lain — ajukan lagi.
                    @endif
                </p>
                <div class="flex-shrink-0 d-grid d-md-block">
                    @if(!$punyaKarya && !$latestApp)
                        <a href="{{ route('mahasiswa.project.create') }}" class="btn btn-aksi">Tambah karya pertama</a>
                    @elseif(!$latestApp || $status === 'REJECTED')
                        <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-aksi">{{ $status === 'REJECTED' ? 'Cari topik lain' : 'Jelajahi topik' }}</a>
                    @elseif($status === 'APPROVED')
                        <a href="{{ route('mahasiswa.application.status') }}" class="btn btn-aksi">Buka grup bimbingan</a>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="panel-tinta panel-tinta-bintang p-4 h-100 d-flex flex-column" aria-labelledby="judul-porto">
            <span class="eyebrow mb-3">Portofolio Saya</span>
            <div class="d-flex align-items-baseline gap-2">
                <span class="stat-angka text-white" style="font-size: 3.4rem;">{{ $projectCount }}</span>
                <span id="judul-porto" class="text-muted">karya diunggah</span>
            </div>
            <p class="text-muted small mt-2 mb-4">Dibaca dosen pemilik topik saat kamu mengajukan diri.</p>
            @if(!$punyaKarya)
                <p class="small mb-3" style="color: var(--pink-glow);"><i class="bi bi-exclamation-circle me-1"></i>Masih kosong — wajib diisi sebelum mengajukan.</p>
            @endif
            <a href="{{ route('mahasiswa.project.index') }}" class="btn btn-light mt-auto align-self-start">Kelola karya</a>
        </section>
    </div>
</div>

<section class="kartu" aria-labelledby="judul-aturan">
    <h2 id="judul-aturan" class="h4 mb-3">Aturan main Pra-TA</h2>
    <ol class="aturan">
        <li><strong>Portofolio dulu</strong>Lengkapi karya perancangan atau analisis sebelum mengajukan.</li>
        <li><strong>Satu topik</strong>Ajukan diri ke maksimal satu topik interest dosen dalam satu waktu.</li>
        <li><strong>Blind matching</strong>Identitas dosen tetap dirahasiakan di portal, juga setelah kamu diterima.</li>
        <li><strong>Keputusan final</strong>Keputusan dosen bersifat final; jika belum lolos, ajukan ke topik lain.</li>
    </ol>
</section>
@endsection
