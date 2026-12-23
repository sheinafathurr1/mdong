@extends('dosen.layouts.app')

@section('title', 'Review Pengajuan')

@push('styles')
<style>
    .antrean { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.75rem; }
    .antrean li a { display: grid; grid-template-columns: auto 1fr auto; gap: 1.25rem; align-items: center; background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.1rem 1.25rem; color: inherit; text-decoration: none; transition: border-color 0.15s ease, background-color 0.15s ease; }
    .antrean li a:hover { border-color: var(--border-strong); background: #fffefa; }
    .antrean li a:focus-visible { outline: 3px solid var(--green); outline-offset: 2px; }
    .antrean .segel-kecil { width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center; background: var(--lav-soft); color: var(--lav-ink); font-family: var(--font-display); font-size: 1.2rem; }
    .antrean h3 { font-size: 1.05rem; margin: 0 0 0.15rem; font-family: var(--font-sans); font-weight: 750; }
    @media (max-width: 575.98px) {
        .antrean li a { grid-template-columns: auto 1fr; }
        .antrean .tindakan { grid-column: 1 / -1; }
    }
</style>
@endpush

@section('content')
<header class="page-header">
    <span class="eyebrow mb-2">Dosen pembimbing</span>
    <h1>Review pengajuan</h1>
    <p>Baca portofolio mahasiswa yang mengajukan diri ke topikmu, lalu putuskan: terima atau tolak.</p>
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
@endif

<ul class="nav nav-pills mb-4 gap-2 nav-scroll-x" id="reviewTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="menunggu-tab" data-bs-toggle="tab" data-bs-target="#menunggu" type="button" role="tab" aria-controls="menunggu" aria-selected="true">
            Menunggu review
            @if($menunggu->total() > 0)
                <span class="chip chip-pink ms-1 py-0">{{ $menunggu->total() }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab" aria-controls="riwayat" aria-selected="false">
            Riwayat keputusan
        </button>
    </li>
</ul>

<div class="tab-content" id="reviewTabContent">
    <div class="tab-pane fade show active" id="menunggu" role="tabpanel" aria-labelledby="menunggu-tab">
        @if($menunggu->isEmpty())
            <div class="kosong-state">
                @include('partials.ilustrasi-kosong', ['varian' => 'rasi'])
                <h2 class="h4">Antrean kosong</h2>
                <p>Belum ada mahasiswa baru yang mengajukan diri ke topikmu.</p>
            </div>
        @else
            <ol class="antrean">
                @foreach($menunggu as $app)
                    <li>
                        <a href="{{ route('dosen.review.show', $app->application_id) }}">
                            <span class="segel-kecil" aria-hidden="true">{{ mb_strtoupper(mb_substr($app->mahasiswa->nama, 0, 1)) }}</span>
                            <div style="min-width: 0;">
                                <h3>{{ $app->mahasiswa->nama }}</h3>
                                <div class="small text-muted tabular">{{ $app->mahasiswa->nim }} · {{ $app->mahasiswa->program_studi }} · masuk {{ \Carbon\Carbon::parse($app->tanggal_submit)->locale('id')->diffForHumans() }}</div>
                                <div class="small text-muted text-truncate">Topik: {{ $app->topik->nama_topik }}</div>
                            </div>
                            <span class="tindakan btn btn-aksi btn-sm">Tinjau portofolio <i class="bi bi-arrow-right ms-1"></i></span>
                        </a>
                    </li>
                @endforeach
            </ol>
            <div class="mt-4">
                {{ $menunggu->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <div class="tab-pane fade" id="riwayat" role="tabpanel" aria-labelledby="riwayat-tab">
        <div class="kartu p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-stack">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">Topik</th>
                            <th class="px-4 py-3">Tanggal keputusan</th>
                            <th class="px-4 py-3 text-center">Keputusan</th>
                            <th class="px-4 py-3 text-end"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $app)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold">{{ $app->mahasiswa->nama }}</div>
                                    <div class="small text-muted tabular">{{ $app->mahasiswa->nim }}</div>
                                </td>
                                <td class="px-4 py-3 text-truncate" style="max-width: 260px;" data-label="Topik">{{ $app->topik->nama_topik }}</td>
                                <td class="px-4 py-3 small text-muted" data-label="Tanggal keputusan">{{ \Carbon\Carbon::parse($app->tanggal_response)->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3 text-center stack-inline" data-label="Keputusan">
                                    @if($app->status === 'APPROVED')
                                        <span class="chip chip-hijau">Diterima</span>
                                    @else
                                        <span class="chip chip-pink">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end stack-actions">
                                    <a href="{{ route('dosen.review.show', $app->application_id) }}" class="btn btn-sm btn-light text-nowrap">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat keputusan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $riwayat->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Kalau URL mengandung parameter halaman riwayat, buka tab Riwayat setelah reload
    if (new URLSearchParams(window.location.search).has('riwayat_page')) {
        new bootstrap.Tab(document.getElementById('riwayat-tab')).show();
    }
</script>
@endpush
