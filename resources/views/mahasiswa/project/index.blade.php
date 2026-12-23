@extends('mahasiswa.layouts.app')

@section('title', 'Portofolio Karya')

@push('styles')
<style>
    .karya { display: flex; flex-direction: column; height: 100%; background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); overflow: hidden; transition: border-color 0.15s ease; }
    .karya:hover { border-color: var(--border-strong); }
    .karya-foto { position: relative; aspect-ratio: 4 / 3; background: var(--surface-2); }
    .karya-foto img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .karya-foto .kosong { position: absolute; inset: 0; display: grid; place-items: center; color: var(--muted); font-size: 0.82rem; text-align: center; background: repeating-linear-gradient(135deg, transparent 0 10px, rgba(28, 25, 34, 0.035) 10px 11px); }
    .karya-foto .jumlah { position: absolute; right: 0.6rem; bottom: 0.6rem; }
    .karya-isi { padding: 1.25rem 1.25rem 0.75rem; flex-grow: 1; }
    .karya-isi h3 { font-size: 1.25rem; margin: 0.6rem 0 0.9rem; }
    .karya-meta { display: grid; grid-template-columns: auto 1fr; gap: 0.25rem 0.75rem; font-size: 0.84rem; margin: 0 0 0.9rem; }
    .karya-meta dt { color: var(--muted); font-weight: 500; }
    .karya-meta dd { margin: 0; font-weight: 650; overflow-wrap: anywhere; }
    .karya-narasi { color: var(--muted); font-size: 0.88rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; margin: 0; }
    .karya-aksi { display: flex; gap: 0.5rem; padding: 0.75rem 1.25rem 1.25rem; }
    .karya-aksi .btn { flex: 1; }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow mb-2">Persiapan</span>
        <h1>Portofolio Karya</h1>
        <p>{{ $projects->total() }} karya tersimpan. Inilah yang dibaca dosen saat kamu mengajukan topik.</p>
    </div>
    @if(!$isLocked)
        <a href="{{ route('mahasiswa.project.create') }}" class="btn btn-aksi flex-shrink-0"><i class="bi bi-plus-lg me-1"></i> Tambah karya</a>
    @endif
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex align-items-start gap-2" role="status">
        <i class="bi bi-check-circle mt-1"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger mb-4 d-flex align-items-start gap-2" role="alert">
        <i class="bi bi-exclamation-octagon mt-1"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if($isLocked)
    <div class="segel mb-4">
        <span class="segel-lilin" aria-hidden="true"><i class="bi bi-lock"></i></span>
        <div>
            <strong>Portofolio terkunci (hanya baca)</strong>
            <p>Kamu sedang dalam pengajuan atau sudah diterima. Selama itu karya tidak bisa ditambah, diubah, atau dihapus supaya dosen menilai data yang sama.</p>
        </div>
    </div>
@endif

@if($projects->isEmpty())
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => 'karya'])
        <h2 class="h4">Belum ada karya</h2>
        <p>Dosen menilai pengajuanmu dari portofolio. Unggah karya perancangan atau analisis terbaikmu, lengkap dengan foto dan narasinya.</p>
        @if(!$isLocked)
            <a href="{{ route('mahasiswa.project.create') }}" class="btn btn-aksi">Tambah karya pertama</a>
        @endif
    </div>
@else
    <div class="row g-4">
        @foreach($projects as $proj)
            @php $sampul = $proj->photos->first(); @endphp
            <div class="col-xl-4 col-md-6">
                <article class="karya">
                    <div class="karya-foto">
                        @if($sampul)
                            <img src="{{ asset('storage/' . $sampul->path) }}" alt="Foto karya {{ $proj->nama_proyek }}" loading="lazy" decoding="async">
                            @if($proj->photos->count() > 1)
                                <span class="chip chip-tinta jumlah"><i class="bi bi-images"></i> {{ $proj->photos->count() }} foto</span>
                            @endif
                        @else
                            <div class="kosong"><span><i class="bi bi-image fs-3 d-block mb-1"></i>Belum ada foto</span></div>
                        @endif
                    </div>
                    <div class="karya-isi">
                        <span class="chip {{ $proj->tipe_proyek == 'Perancangan' ? 'chip-pink' : 'chip-lav' }}">{{ $proj->tipe_proyek }}</span>
                        <h3>{{ $proj->nama_proyek }}</h3>
                        <dl class="karya-meta">
                            <dt>Teknik</dt><dd>{{ $proj->teknik ?: '-' }}</dd>
                            <dt>Skill Set</dt><dd>{{ $proj->metode ?: '-' }}</dd>
                            <dt>Material</dt><dd>{{ $proj->material ?: '-' }}</dd>
                        </dl>
                        <p class="karya-narasi">{{ $proj->narasi }}</p>
                    </div>
                    @if(!$isLocked)
                        <div class="karya-aksi">
                            <a href="{{ route('mahasiswa.project.edit', $proj->project_id) }}" class="btn btn-light btn-sm">Edit</a>
                            <form action="{{ route('mahasiswa.project.destroy', $proj->project_id) }}" method="POST" class="d-flex flex-grow-1" onsubmit="return confirmSubmit(this, { title: 'Hapus karya ini?', message: 'Karya beserta fotonya dihapus permanen dan tidak bisa dikembalikan.', confirmText: 'Ya, hapus', icon: 'bi-trash3' })">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus</button>
                            </form>
                        </div>
                    @endif
                </article>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

    @if(!$isLocked)
        <div class="panel-tinta p-4 mt-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="h4 mb-1">Sudah selesai menyusun?</h2>
                <p class="text-muted small mb-0">Periksa sekali lagi. Begitu mengajukan topik, portofolio terkunci sampai ada keputusan.</p>
            </div>
            <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-light flex-shrink-0">Jelajahi topik</a>
        </div>
    @endif
@endif
@endsection
