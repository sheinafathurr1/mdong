@extends('dosen.layouts.app')

@section('title', 'Kelola Peserta')

@push('styles')
<style>
    .ringkasan { display: grid; grid-template-columns: repeat(5, 1fr); background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); overflow: hidden; }
    .ringkasan > div { padding: 1.1rem 1.25rem; }
    .ringkasan > div + div { border-left: 1px solid var(--border); }
    .ringkasan .stat-angka { font-size: 2.1rem; }
    @media (max-width: 991.98px) {
        .ringkasan { grid-template-columns: repeat(2, 1fr); }
        .ringkasan > div + div { border-left: 0; }
        .ringkasan > div { border-top: 1px solid var(--border); }
        .ringkasan > div:nth-child(-n+2) { border-top: 0; }
        .ringkasan > div:nth-child(even) { border-left: 1px solid var(--border); }
        .ringkasan > div:last-child { grid-column: 1 / -1; border-left: 0; }
    }
    .gulungan { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); margin-bottom: 0.75rem; }
    .gulungan > summary { list-style: none; cursor: pointer; display: grid; grid-template-columns: minmax(0, 1fr) 220px auto; gap: 1.5rem; align-items: center; padding: 1rem 1.25rem; min-height: 64px; }
    .gulungan > summary::-webkit-details-marker { display: none; }
    .gulungan > summary::after { content: "\F282"; font-family: "bootstrap-icons"; color: var(--muted); transition: transform 0.15s ease; }
    .gulungan[open] > summary::after { transform: rotate(180deg); }
    .gulungan > summary:focus-visible { outline: 3px solid var(--green); outline-offset: -3px; border-radius: var(--r-lg); }
    .gulungan .isi { border-top: 1px dashed var(--border-strong); }
    @media (max-width: 767.98px) {
        .gulungan > summary { grid-template-columns: 1fr auto; gap: 0.75rem; }
        .gulungan > summary .meter { grid-column: 1 / 2; grid-row: 2; }
    }
    .assign-form { display: flex; gap: 0.5rem; }
    .assign-form .form-select { min-width: 0; }
    @media (max-width: 575.98px) { .assign-form { flex-direction: column; } }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow mb-2">Admin Prodi{{ $periode ? ' · ' . ($isPeriodeAktif ? 'periode aktif' : 'periode terakhir, tidak aktif') : '' }}</span>
        <h1>Kelola peserta</h1>
        <p>Sebaran peserta per topik{{ $periode ? ' — periode ' . $periode->nama_kode : '' }}. Dihitung langsung dari database setiap halaman dibuka.</p>
    </div>
    @if($periode)
        <a href="{{ route('dosen.prodi.peserta.export') }}" class="btn btn-aksi flex-shrink-0"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
    @endif
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-4 d-flex gap-2 align-items-start" role="alert"><i class="bi bi-exclamation-octagon mt-1"></i><div>{{ session('error') }}</div></div>
@endif
@if($errors->any())
    <div class="alert alert-danger mb-4" role="alert">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(!$periode)
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => 'rasi'])
        <h2 class="h4">Belum ada periode akademik</h2>
        <p>Buat periode terlebih dahulu di menu Setting Periode.</p>
        <a href="{{ route('dosen.prodi.periode.index') }}" class="btn btn-aksi">Buka Setting Periode</a>
    </div>
@else
    @php
        $totalKuota = $topiks->sum('limit_bimbingan');
        $totalDiterima = $topiks->sum('jumlah_diterima');
        $totalMenunggu = $topiks->sum('jumlah_menunggu');
    @endphp

    <div class="ringkasan mb-5">
        <div><div class="stat-label">Topik</div><div class="stat-angka">{{ $topiks->count() }}</div></div>
        <div><div class="stat-label">Total kuota</div><div class="stat-angka">{{ $totalKuota }}</div></div>
        <div><div class="stat-label">Diterima</div><div class="stat-angka" style="color: var(--green);">{{ $totalDiterima }}</div></div>
        <div><div class="stat-label">Menunggu review</div><div class="stat-angka" style="color: var(--amber);">{{ $totalMenunggu }}</div></div>
        <div><div class="stat-label">Belum dapat topik</div><div class="stat-angka" style="color: var(--pink);">{{ $belumDapatTopik->total() }}</div></div>
    </div>

    {{-- ============ SEBARAN PER TOPIK ============ --}}
    <h2 class="h3 mb-3">Sebaran Peserta per Topik</h2>

    @if($topiks->isEmpty())
        <div class="alert alert-info mb-5">Belum ada topik yang dipublikasikan dosen pada periode ini.</div>
    @else
        <div class="mb-5">
            @foreach($topiks as $topik)
                <details class="gulungan">
                    <summary>
                        <div style="min-width: 0;">
                            <div class="fw-bold">{{ $topik->nama_topik }}</div>
                            <div class="small text-muted">{{ $topik->dosen->nama ?? '-' }} ({{ $topik->dosen->kode ?? '-' }})
                                @if($topik->jumlah_menunggu > 0)
                                    · <span class="chip chip-amber py-0">{{ $topik->jumlah_menunggu }} menunggu</span>
                                @endif
                            </div>
                        </div>
                        <div class="meter">
                            @include('partials.benang', ['terisi' => $topik->jumlah_diterima, 'total' => $topik->limit_bimbingan, 'label' => 'Diterima'])
                        </div>
                    </summary>
                    <div class="isi">
                        @if($topik->applications->isEmpty())
                            <div class="p-4 text-muted small fst-italic">Belum ada mahasiswa yang diterima di topik ini.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table align-middle mb-0 table-stack">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2">Nama mahasiswa</th>
                                            <th class="px-4 py-2">NIM</th>
                                            <th class="px-4 py-2">Kelas</th>
                                            <th class="px-4 py-2 text-end"><span class="visually-hidden">Aksi</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topik->applications as $app)
                                            <tr>
                                                <td class="px-4 fw-bold">{{ $app->mahasiswa->nama }}</td>
                                                <td class="px-4 stack-inline tabular" data-label="NIM">{{ $app->mahasiswa->nim }}</td>
                                                <td class="px-4 stack-inline" data-label="Kelas">{{ $app->mahasiswa->kelas ?? '-' }}</td>
                                                <td class="px-4 text-end stack-actions">
                                                    <form action="{{ route('dosen.prodi.peserta.destroy', $app->application_id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirmSubmit(this, { title: 'Hapus dari bimbingan?', message: {{ Js::from($app->mahasiswa->nama . ' akan dihapus dari topik ' . $topik->nama_topik . '. Kuota topik dikembalikan dan mahasiswa bisa mengajukan topik lagi.') }}, confirmText: 'Ya, hapus', icon: 'bi-person-x' })">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-person-x me-1"></i> Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
    @endif

    {{-- ============ MAHASISWA BELUM DAPAT TOPIK ============ --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
        <h2 class="h3 mb-0">Mahasiswa belum dapat topik</h2>
        <form method="GET" action="{{ route('dosen.prodi.peserta.index') }}" class="d-flex gap-2" role="search">
            <label for="q" class="visually-hidden">Cari nama atau NIM</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIM…">
            <button type="submit" class="btn btn-tinta" aria-label="Cari"><i class="bi bi-search"></i></button>
        </form>
    </div>

    @if(!$isPeriodeAktif)
        <div class="alert alert-warning small"><i class="bi bi-info-circle me-1"></i> Assign mahasiswa hanya bisa dilakukan saat ada periode akademik yang aktif.</div>
    @elseif($topikTersedia->isEmpty())
        <div class="alert alert-warning small"><i class="bi bi-info-circle me-1"></i> Semua topik di periode ini sudah penuh. Minta dosen menambah kuota bimbingan agar mahasiswa bisa di-assign.</div>
    @endif

    <div class="kartu p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-stack">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Status saat ini</th>
                        <th class="px-4 py-3" style="min-width: 340px;">Assign ke topik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($belumDapatTopik as $mhs)
                        @php $pending = $mhs->applications->first(); @endphp
                        <tr>
                            <td class="px-4">
                                <div class="fw-bold">{{ $mhs->nama }}</div>
                                <div class="small text-muted tabular">{{ $mhs->nim }}</div>
                            </td>
                            <td class="px-4 stack-inline" data-label="Kelas">{{ $mhs->kelas ?? '-' }}</td>
                            <td class="px-4 small" data-label="Status saat ini">
                                @if($pending)
                                    <span class="chip chip-amber">Menunggu review</span>
                                    <div class="text-muted mt-1">{{ $pending->topik->nama_topik ?? '-' }}</div>
                                @else
                                    <span class="chip">Belum mendaftar</span>
                                @endif
                            </td>
                            <td class="px-4" data-label="Assign ke topik">
                                @if($isPeriodeAktif && $topikTersedia->isNotEmpty())
                                    <form action="{{ route('dosen.prodi.peserta.assign') }}" method="POST" class="assign-form"
                                          onsubmit="return confirmSubmit(this, { title: 'Assign mahasiswa?', message: {{ Js::from($mhs->nama . ' langsung diterima (APPROVED) di topik yang dipilih. Pengajuan lain yang masih menunggu dibatalkan.') }}, confirmText: 'Ya, assign', confirmClass: 'btn-aksi', icon: 'bi-person-check', iconWrapClass: 'bg-success-subtle text-success' })">
                                        @csrf
                                        <input type="hidden" name="mahasiswa_id" value="{{ $mhs->mahasiswa_id }}">
                                        <label class="visually-hidden" for="topik-{{ $mhs->mahasiswa_id }}">Topik untuk {{ $mhs->nama }}</label>
                                        <select name="topik_id" id="topik-{{ $mhs->mahasiswa_id }}" class="form-select form-select-sm" required>
                                            <option value="" selected disabled>Pilih topik…</option>
                                            @foreach($topikTersedia as $t)
                                                <option value="{{ $t->topik_id }}" {{ $pending && $pending->topik_id === $t->topik_id ? 'selected' : '' }}>
                                                    {{ $t->nama_topik }} ({{ $t->dosen->kode ?? '-' }}) — sisa {{ $t->limit_bimbingan - $t->limit_applied }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-aksi text-nowrap">Assign</button>
                                    </form>
                                @else
                                    <span class="small text-muted fst-italic">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                {{ request('q') ? 'Tidak ada mahasiswa yang cocok dengan pencarian.' : 'Semua mahasiswa sudah mendapatkan topik.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $belumDapatTopik->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
