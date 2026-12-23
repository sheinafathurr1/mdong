@extends('mahasiswa.layouts.app')

@section('title', 'Eksplorasi Topik')

@push('styles')
<style>
    .cari-topik { display: grid; grid-template-columns: 1fr 200px auto; gap: 0.5rem; }
    .cari-topik .input-cari { position: relative; }
    .cari-topik .input-cari i { position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: var(--muted); }
    .cari-topik .input-cari .form-control { padding-left: 2.5rem; }
    .cari-topik .hapus-cari { position: absolute; right: 0.25rem; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; display: grid; place-items: center; color: var(--muted); border-radius: 8px; }

    /* Daftar isi topik: tiap topik satu baris, bukan kartu seragam */
    .daftar-topik { list-style: none; margin: 0; padding: 0; border-top: 1px solid var(--border); counter-reset: topik; }
    .daftar-topik > li { border-bottom: 1px solid var(--border); counter-increment: topik; }
    .baris-topik {
        display: grid;
        grid-template-columns: 3.25rem minmax(0, 1fr) 220px 1.5rem;
        gap: 1.25rem;
        align-items: center;
        padding: 1.4rem 0.75rem;
        color: inherit;
        text-decoration: none;
        border-radius: var(--r-md);
        transition: background-color 0.15s ease;
    }
    .baris-topik:hover { background: var(--surface); color: inherit; }
    .baris-topik:hover .panah { transform: translateX(4px); color: var(--ink); }
    .baris-topik::before { content: counter(topik, decimal-leading-zero); font-family: var(--font-display); font-size: 1.6rem; color: var(--lav-ink); opacity: 0.55; line-height: 1; }
    .baris-topik h3 { font-size: 1.3rem; margin-bottom: 0.35rem; }
    .baris-topik .ringkas { color: var(--muted); font-size: 0.88rem; margin: 0 0 0.6rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .baris-topik .panah { color: var(--muted); transition: transform 0.15s ease, color 0.15s ease; }
    .status-kuota { font-size: 0.75rem; font-weight: 700; margin-top: 0.45rem; }
    @media (max-width: 767.98px) {
        .cari-topik { grid-template-columns: 1fr 1fr; }
        .cari-topik .input-cari { grid-column: 1 / -1; }
        .baris-topik { grid-template-columns: 2.25rem minmax(0, 1fr); gap: 0.5rem 0.9rem; padding: 1.15rem 0.25rem; align-items: start; }
        .baris-topik::before { font-size: 1.25rem; padding-top: 0.2rem; }
        .baris-topik .kuota { grid-column: 2; }
        .baris-topik .panah { display: none; }
        .baris-topik h3 { font-size: 1.15rem; }
    }
</style>
@endpush

@section('content')
<header class="page-header">
    <span class="eyebrow mb-2">Periode {{ $periodeAktif->nama_kode ?? 'aktif' }}</span>
    <h1>Eksplorasi Topik Interest</h1>
    <p>Topik ditulis dosen Prodi Kriya tanpa menampilkan nama — pilih karena isinya, bukan karena siapa pembimbingnya.</p>
</header>

@if($hasApplication)
    <div class="segel mb-4">
        <span class="segel-lilin" aria-hidden="true"><i class="bi bi-lock"></i></span>
        <div>
            <strong>Kamu sedang dalam proses pengajuan</strong>
            <p>Topik lain tetap bisa dibaca, tetapi tombol ajukan terkunci sampai dosen memberi keputusan. <a href="{{ route('mahasiswa.application.status') }}" class="fw-semibold">Lihat status</a></p>
        </div>
    </div>
@endif

<form action="{{ route('mahasiswa.topik.index') }}" method="GET" class="cari-topik mb-4" role="search">
    <div class="input-cari">
        <i class="bi bi-search" aria-hidden="true"></i>
        <label for="cari" class="visually-hidden">Cari topik</label>
        <input type="search" id="cari" name="search" class="form-control" placeholder="Cari kata kunci, mis. eco print, upcycle…" value="{{ request('search') }}">
        @if(request('search'))
            <a href="{{ route('mahasiswa.topik.index', ['ketersediaan' => request('ketersediaan')]) }}" class="hapus-cari" aria-label="Hapus kata kunci"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
    <label for="ketersediaan" class="visually-hidden">Ketersediaan kuota</label>
    <select id="ketersediaan" name="ketersediaan" class="form-select" onchange="this.form.submit()">
        <option value="semua" {{ request('ketersediaan') != 'tersedia' ? 'selected' : '' }}>Semua kuota</option>
        <option value="tersedia" {{ request('ketersediaan') == 'tersedia' ? 'selected' : '' }}>Masih tersedia</option>
    </select>
    <button type="submit" class="btn btn-tinta">Cari</button>
</form>

@if($topiks->isEmpty())
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => (request('search') || request('ketersediaan') == 'tersedia') ? 'cari' : 'rasi'])
        @if(request('search') || request('ketersediaan') == 'tersedia')
            <h2 class="h4">Tidak ada topik yang cocok</h2>
            <p>
                @if(request('search'))
                    Tidak ditemukan topik untuk kata kunci <strong>“{{ request('search') }}”</strong>@if(request('ketersediaan') == 'tersedia') dengan kuota tersisa @endif.
                @else
                    Semua topik sudah penuh untuk saat ini.
                @endif
            </p>
            <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-light">Tampilkan semua topik</a>
        @else
            <h2 class="h4">Belum ada topik terbuka</h2>
            <p class="mb-0">Dosen belum mempublikasikan topik interest untuk periode ini. Sambil menunggu, rapikan portofoliomu.</p>
        @endif
    </div>
@else
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <div class="stat-label">
            @if(request('search') || request('ketersediaan') == 'tersedia')
                {{ $topiks->total() }} hasil
            @else
                {{ $topiks->total() }} topik terbuka
            @endif
        </div>
        @if($topiks->lastPage() > 1)
            <div class="small text-muted">Halaman {{ $topiks->currentPage() }} dari {{ $topiks->lastPage() }}</div>
        @endif
    </div>

    <ol class="daftar-topik" style="counter-reset: topik {{ $topiks->firstItem() - 1 }};">
        @foreach($topiks as $topik)
            @php
                $sisa = $topik->limit_bimbingan - $topik->limit_applied;
                $reservasiPenuh = $topik->reservasi_applied >= $topik->limit_reservasi;
            @endphp
            <li>
                <a href="{{ route('mahasiswa.topik.show', $topik->topik_id) }}" class="baris-topik">
                    <div>
                        <h3>{{ $topik->nama_topik }}</h3>
                        <p class="ringkas">{{ $topik->deskripsi_plain }}</p>
                        @include('partials.topik-tags', ['topik' => $topik, 'ringkas' => true])
                    </div>
                    <div class="kuota">
                        @include('partials.benang', ['terisi' => $topik->limit_applied, 'total' => $topik->limit_bimbingan, 'label' => 'Kuota terisi'])
                        <div class="status-kuota {{ $sisa <= 0 || $reservasiPenuh ? 'text-danger' : 'text-success' }}">
                            @if($sisa <= 0)
                                Kuota penuh
                            @elseif($reservasiPenuh)
                                Antrean review penuh
                            @else
                                Sisa {{ $sisa }} slot
                            @endif
                        </div>
                    </div>
                    <i class="bi bi-arrow-right panah" aria-hidden="true"></i>
                </a>
            </li>
        @endforeach
    </ol>

    <div class="mt-4">
        {{ $topiks->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
