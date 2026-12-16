@extends('dosen.layouts.app')

@section('title', 'Kelola Peserta')

@section('content')
<style>
    .page-header { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 2.5rem; border-radius: 24px; border: 1px solid #ffffff; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); margin-bottom: 2rem; }
    .stat-mini { border: 1px solid #e2e8f0; border-radius: 18px; background: #ffffff; padding: 1.25rem 1.5rem; height: 100%; }
    .stat-mini .angka { font-size: 1.9rem; font-weight: 900; line-height: 1.1; }
    .topik-accordion .accordion-item { border: 1px solid #e2e8f0; border-radius: 16px !important; margin-bottom: 0.75rem; overflow: hidden; }
    .topik-accordion .accordion-button { padding: 1rem 1.25rem; box-shadow: none; }
    .topik-accordion .accordion-button:not(.collapsed) { background: #f8fafc; color: #0f172a; }
    @media (max-width: 575.98px) {
        .page-header { padding: 1.5rem; border-radius: 20px; margin-bottom: 1.5rem; }
        .page-header .btn { width: 100%; }
    }
</style>

<div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-dark text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">MODUL PRODI</span>
            @if($periode)
                <span class="badge {{ $isPeriodeAktif ? 'bg-success-subtle text-success border border-success' : 'bg-white text-secondary border' }} px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                    {{ $isPeriodeAktif ? 'PERIODE AKTIF' : 'PERIODE TERAKHIR (TIDAK AKTIF)' }}
                </span>
            @endif
        </div>
        <h2 class="fw-black text-dark mb-1" style="font-weight: 900;">Kelola Peserta</h2>
        <p class="text-muted mb-0 fw-medium">
            Sebaran peserta per topik{{ $periode ? ' — periode ' . $periode->nama_kode : '' }}. Data dihitung langsung dari database setiap halaman dibuka.
        </p>
    </div>
    @if($periode)
        <a href="{{ route('dosen.prodi.peserta.export') }}" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm px-4 text-nowrap">
            <i class="bi bi-file-earmark-excel-fill me-2"></i> Export Excel
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success bg-success-subtle border-success border-2 p-3 rounded-4 mb-4 d-flex align-items-center">
        <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i>
        <div class="fw-bold text-success-emphasis">{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger bg-danger-subtle border-danger border-2 p-3 rounded-4 mb-4 d-flex align-items-center">
        <i class="bi bi-exclamation-octagon-fill fs-5 me-3 text-danger"></i>
        <div class="fw-bold text-danger-emphasis">{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger bg-danger-subtle border-danger border-2 p-3 rounded-4 mb-4">
        <ul class="mb-0 ps-3 small fw-medium text-danger-emphasis">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(!$periode)
    <div class="card border-0 shadow-sm rounded-4 text-center py-5">
        <div class="card-body py-4">
            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold">Belum Ada Periode Akademik</h5>
            <p class="text-muted mb-0">Buat periode terlebih dahulu di menu Setting Periode.</p>
        </div>
    </div>
@else
    @php
        $totalKuota = $topiks->sum('limit_bimbingan');
        $totalDiterima = $topiks->sum('jumlah_diterima');
        $totalMenunggu = $topiks->sum('jumlah_menunggu');
    @endphp

    <div class="row g-3 mb-5">
        <div class="col-6 col-lg">
            <div class="stat-mini"><div class="small text-muted fw-bold text-uppercase">Topik</div><div class="angka">{{ $topiks->count() }}</div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-mini"><div class="small text-muted fw-bold text-uppercase">Total Kuota</div><div class="angka">{{ $totalKuota }}</div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-mini"><div class="small text-muted fw-bold text-uppercase">Diterima</div><div class="angka text-success">{{ $totalDiterima }}</div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-mini"><div class="small text-muted fw-bold text-uppercase">Menunggu Review</div><div class="angka text-warning">{{ $totalMenunggu }}</div></div>
        </div>
        <div class="col-12 col-lg">
            <div class="stat-mini"><div class="small text-muted fw-bold text-uppercase">Belum Dapat Topik</div><div class="angka text-danger">{{ $belumDapatTopik->total() }}</div></div>
        </div>
    </div>

    {{-- ============ SEBARAN PER TOPIK ============ --}}
    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-diagram-3 me-2"></i>Sebaran Peserta per Topik</h5>

    @if($topiks->isEmpty())
        <div class="alert alert-light border rounded-4 p-4 text-muted mb-5">Belum ada topik yang dipublikasikan dosen pada periode ini.</div>
    @else
        <div class="accordion topik-accordion mb-5" id="accordionSebaran">
            @foreach($topiks as $topik)
                @php $persen = $topik->limit_bimbingan > 0 ? min(100, $topik->jumlah_diterima / $topik->limit_bimbingan * 100) : 0; @endphp
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sebaran-{{ $topik->topik_id }}">
                            <div class="w-100 pe-3">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $topik->nama_topik }}</div>
                                        <div class="small text-muted">{{ $topik->dosen->nama ?? '-' }} ({{ $topik->dosen->kode ?? '-' }})</div>
                                    </div>
                                    <div class="text-md-end small text-nowrap">
                                        <span class="fw-bold {{ $topik->jumlah_diterima >= $topik->limit_bimbingan ? 'text-danger' : 'text-dark' }}">{{ $topik->jumlah_diterima }} / {{ $topik->limit_bimbingan }} diterima</span>
                                        @if($topik->jumlah_menunggu > 0)
                                            <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $topik->jumlah_menunggu }} menunggu</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="progress mt-2 rounded-pill" style="height: 6px;">
                                    <div class="progress-bar {{ $persen >= 100 ? 'bg-danger' : 'bg-dark' }}" style="width: {{ $persen }}%;"></div>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="sebaran-{{ $topik->topik_id }}" class="accordion-collapse collapse" data-bs-parent="#accordionSebaran">
                        <div class="accordion-body p-0">
                            @if($topik->applications->isEmpty())
                                <div class="p-4 text-muted small fst-italic">Belum ada mahasiswa yang diterima di topik ini.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0 table-stack">
                                        <thead class="bg-light small text-muted text-uppercase">
                                            <tr>
                                                <th class="px-4 py-2">Nama Mahasiswa</th>
                                                <th class="px-4 py-2">NIM</th>
                                                <th class="px-4 py-2">Kelas</th>
                                                <th class="px-4 py-2 text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($topik->applications as $app)
                                                <tr>
                                                    <td class="px-4 fw-bold">{{ $app->mahasiswa->nama }}</td>
                                                    <td class="px-4 stack-inline" data-label="NIM">{{ $app->mahasiswa->nim }}</td>
                                                    <td class="px-4 stack-inline" data-label="Kelas">{{ $app->mahasiswa->kelas ?? '-' }}</td>
                                                    <td class="px-4 text-end stack-actions">
                                                        <form action="{{ route('dosen.prodi.peserta.destroy', $app->application_id) }}" method="POST" class="d-inline"
                                                              onsubmit="return confirmSubmit(this, { title: 'Hapus dari Bimbingan?', message: {{ Js::from($app->mahasiswa->nama . ' akan dihapus dari topik ' . $topik->nama_topik . '. Kuota topik dikembalikan dan mahasiswa bisa mendaftar topik lagi.') }}, confirmText: 'Ya, Hapus', icon: 'bi-person-x-fill' })">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                                                                <i class="bi bi-person-x me-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ============ MAHASISWA BELUM DAPAT TOPIK ============ --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-exclamation me-2"></i>Mahasiswa Belum Dapat Topik</h5>
        <form method="GET" action="{{ route('dosen.prodi.peserta.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill" placeholder="Cari nama / NIM...">
            <button type="submit" class="btn btn-dark rounded-pill px-3"><i class="bi bi-search"></i></button>
        </form>
    </div>

    @if(!$isPeriodeAktif)
        <div class="alert alert-warning border-warning rounded-4 p-3 small fw-medium">
            <i class="bi bi-info-circle me-1"></i> Assign mahasiswa hanya bisa dilakukan saat ada periode akademik yang aktif.
        </div>
    @elseif($topikTersedia->isEmpty())
        <div class="alert alert-warning border-warning rounded-4 p-3 small fw-medium">
            <i class="bi bi-info-circle me-1"></i> Semua topik di periode ini sudah penuh. Minta dosen menambah kuota bimbingan agar mahasiswa bisa di-assign.
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-stack">
                <thead class="bg-light small text-muted text-uppercase">
                    <tr>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Status Saat Ini</th>
                        <th class="px-4 py-3" style="min-width: 320px;">Assign ke Topik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($belumDapatTopik as $mhs)
                        @php $pending = $mhs->applications->first(); @endphp
                        <tr>
                            <td class="px-4">
                                <div class="fw-bold text-dark">{{ $mhs->nama }}</div>
                                <div class="small text-muted">{{ $mhs->nim }}</div>
                            </td>
                            <td class="px-4 stack-inline" data-label="Kelas">{{ $mhs->kelas ?? '-' }}</td>
                            <td class="px-4 small" data-label="Status Saat Ini">
                                @if($pending)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill">Menunggu review</span>
                                    <div class="text-muted mt-1">{{ $pending->topik->nama_topik ?? '-' }}</div>
                                @else
                                    <span class="badge bg-light text-secondary border rounded-pill">Belum mendaftar</span>
                                @endif
                            </td>
                            <td class="px-4" data-label="Assign ke Topik">
                                @if($isPeriodeAktif && $topikTersedia->isNotEmpty())
                                    <form action="{{ route('dosen.prodi.peserta.assign') }}" method="POST" class="d-flex gap-2"
                                          onsubmit="return confirmSubmit(this, { title: 'Assign Mahasiswa?', message: {{ Js::from($mhs->nama . ' akan langsung diterima (APPROVED) di topik yang dipilih. Pengajuan lain yang masih menunggu akan dibatalkan.') }}, confirmText: 'Ya, Assign', confirmClass: 'btn-dark', icon: 'bi-person-check-fill', iconWrapClass: 'bg-success-subtle text-success' })">
                                        @csrf
                                        <input type="hidden" name="mahasiswa_id" value="{{ $mhs->mahasiswa_id }}">
                                        <select name="topik_id" class="form-select form-select-sm rounded-pill" required>
                                            <option value="" selected disabled>Pilih topik...</option>
                                            @foreach($topikTersedia as $t)
                                                <option value="{{ $t->topik_id }}" {{ $pending && $pending->topik_id === $t->topik_id ? 'selected' : '' }}>
                                                    {{ $t->nama_topik }} ({{ $t->dosen->kode ?? '-' }}) — sisa {{ $t->limit_bimbingan - $t->limit_applied }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold text-nowrap">Assign</button>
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
