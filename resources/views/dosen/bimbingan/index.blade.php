@extends('dosen.layouts.app')

@section('title', 'Bimbingan Saya')

@push('styles')
<style>
    .daftar-bimbingan { list-style: none; margin: 0; padding: 0; background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); overflow: hidden; }
    .daftar-bimbingan li { display: grid; grid-template-columns: auto minmax(0, 1.2fr) minmax(0, 1.5fr) auto; gap: 1.25rem; align-items: center; padding: 1rem 1.25rem; }
    .daftar-bimbingan li + li { border-top: 1px solid var(--border); }
    .daftar-bimbingan .foto { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; }
    .daftar-bimbingan .nama { font-weight: 750; overflow-wrap: anywhere; }
    .daftar-bimbingan .aksi { display: flex; gap: 0.5rem; }
    @media (max-width: 767.98px) {
        .daftar-bimbingan li { grid-template-columns: auto 1fr; gap: 0.75rem 1rem; }
        .daftar-bimbingan .topik, .daftar-bimbingan .aksi { grid-column: 1 / -1; }
        .daftar-bimbingan .aksi .btn { flex: 1; }
    }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow mb-2">Dosen pembimbing</span>
        <h1>Bimbingan saya</h1>
        <p>Mahasiswa Pra-TA yang sudah kamu terima. Hubungi mereka untuk memulai bimbingan.</p>
    </div>
    <div class="text-md-end flex-shrink-0">
        <div class="stat-angka">{{ $bimbingans->total() }}</div>
        <div class="stat-label">mahasiswa</div>
    </div>
</header>

@if($bimbingans->isEmpty())
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => 'rasi'])
        <h2 class="h4">Belum ada mahasiswa bimbingan</h2>
        <p>Mahasiswa muncul di sini setelah kamu menerima pengajuannya di menu Review.</p>
        <a href="{{ route('dosen.review.index') }}" class="btn btn-aksi">Cek antrean review</a>
    </div>
@else
    <ol class="daftar-bimbingan">
        @foreach($bimbingans as $app)
            @php $mhs = $app->mahasiswa; $wa = preg_replace('/[^0-9]/', '', $mhs->no_tlp ?? ''); @endphp
            <li>
                @if($mhs->visual_path)
                    <img src="{{ asset('storage/' . $mhs->visual_path) }}" alt="" class="foto" loading="lazy" decoding="async">
                @else
                    <span class="avatar-huruf" style="width: 52px; height: 52px; font-size: 1.3rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($mhs->nama, 0, 1)) }}</span>
                @endif
                <div>
                    <div class="nama">{{ $mhs->nama }}</div>
                    <div class="small text-muted tabular">{{ $mhs->nim }}{{ $mhs->kelas ? ' · ' . $mhs->kelas : '' }}</div>
                </div>
                <div class="topik small">
                    <div class="stat-label" style="font-size: 0.65rem;">Topik</div>
                    <div class="text-truncate" title="{{ $app->topik->nama_topik }}">{{ $app->topik->nama_topik }}</div>
                </div>
                <div class="aksi">
                    @if($wa !== '')
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm" aria-label="Hubungi {{ $mhs->nama }} lewat WhatsApp">
                            <i class="bi bi-whatsapp text-success"></i> <span class="d-md-none d-xl-inline">WhatsApp</span>
                        </a>
                    @endif
                    <a href="{{ route('dosen.review.show', $app->application_id) }}" class="btn btn-tinta btn-sm">Profil & karya</a>
                </div>
            </li>
        @endforeach
    </ol>

    <div class="mt-4">
        {{ $bimbingans->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
