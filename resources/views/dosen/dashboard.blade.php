@extends('dosen.layouts.app')

@section('title', 'Beranda')

@section('content')
<header class="page-header">
    <span class="eyebrow mb-2">{{ $periodeAktif ? 'Periode ' . $periodeAktif->nama_kode : 'Tidak ada periode aktif' }}</span>
    <h1>Selamat datang, {{ rtrim($user->nama, '.') }}.</h1>
    <p>Baca portofolio yang masuk, pilih mahasiswa yang paling cocok dengan topikmu, dan pantau kuota bimbingan.</p>
</header>

@if(!$periodeAktif)
    <div class="alert alert-danger mb-4 d-flex gap-3 align-items-start" role="status">
        <i class="bi bi-calendar-x fs-4"></i>
        <div>
            <strong class="d-block mb-1">Pra-TA sedang ditutup</strong>
            Belum ada periode akademik yang aktif. Topik interest baru dan penerimaan mahasiswa dibuka lagi setelah Admin Prodi mengaktifkan periode.
        </div>
    </div>

@elseif(!$topik)
    <div class="kosong-state mb-4">
        @include('partials.ilustrasi-kosong', ['varian' => 'tulis'])
        <h2 class="h4">Topik interest belum ditulis</h2>
        <p>Periode <strong>{{ $periodeAktif->nama_kode }}</strong> sedang berjalan. Tulis topik dan kuota bimbinganmu supaya mahasiswa bisa mulai mengajukan diri.</p>
        <a href="{{ route('dosen.topik.create') }}" class="btn btn-aksi btn-lg">Tulis topik interest</a>
    </div>

@else
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <section class="kartu h-100 d-flex flex-column" aria-labelledby="judul-antrean">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="stat-label" id="judul-antrean">Antrean review portofolio</div>
                    @if($menungguReview > 0)
                        <span class="chip chip-pink"><span class="sparkle kerlip"></span> Butuh keputusan</span>
                    @endif
                </div>
                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="stat-angka" style="font-size: 3.6rem;">{{ $menungguReview }}</span>
                    <span class="text-muted">pengajuan menunggu</span>
                </div>
                @if($menungguReview > 0)
                    <p class="text-muted mb-4">{{ $menungguReview }} mahasiswa menunggu keputusanmu untuk topik <strong class="text-body">“{{ $topik->nama_topik }}”</strong>. Keputusanmu final setelah dikirim.</p>
                    <a href="{{ route('dosen.review.index') }}" class="btn btn-aksi mt-auto align-self-start">Mulai review</a>
                @else
                    <p class="text-muted mb-4"><i class="bi bi-check2-circle text-success me-1"></i> Semua pengajuan sudah diputuskan. Antreanmu bersih.</p>
                    <a href="{{ route('dosen.review.index') }}" class="btn btn-light mt-auto align-self-start">Lihat riwayat review</a>
                @endif
            </section>
        </div>

        <div class="col-lg-5">
            <section class="panel-tinta panel-tinta-bintang p-4 h-100 d-flex flex-column" aria-labelledby="judul-kuota">
                <span class="eyebrow mb-3" id="judul-kuota">Kuota bimbingan</span>
                <h2 class="h4 mb-4">{{ $topik->nama_topik }}</h2>
                @include('partials.benang', ['terisi' => $topik->limit_applied, 'total' => $topik->limit_bimbingan, 'label' => 'Mahasiswa diterima'])
                <p class="small mt-2 mb-4 {{ $sisaLimit <= 0 ? '' : 'text-muted' }}" @if($sisaLimit <= 0) style="color: var(--pink-glow);" @endif>
                    {{ $sisaLimit <= 0 ? 'Kuota penuh.' : 'Sisa ' . $sisaLimit . ' slot.' }}
                </p>
                <a href="{{ route('dosen.topik.index') }}" class="btn btn-light mt-auto align-self-start">Detail topik</a>
            </section>
        </div>
    </div>
@endif

{{-- ============ KHUSUS ADMIN PRODI: SEBARAN PESERTA ============ --}}
@if($user->is_admin === 'YES')
    <section class="kartu p-0 overflow-hidden mb-4" aria-labelledby="judul-sebaran">
        <div class="p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 border-bottom">
            <div>
                <span class="chip chip-hijau mb-2"><i class="bi bi-shield-lock"></i> Admin Prodi</span>
                <h2 id="judul-sebaran" class="h3 mb-1">Sebaran Peserta per Topik</h2>
                <p class="text-muted small mb-0">
                    {{ $periodeAktif ? 'Periode ' . $periodeAktif->nama_kode . ' · data per ' . now()->format('d M Y, H:i') : 'Tidak ada periode aktif.' }}
                    @if($jumlahBelumDapatTopik > 0)
                        · <span class="text-danger fw-bold">{{ $jumlahBelumDapatTopik }} mahasiswa belum dapat topik</span>
                    @endif
                    · Penyimpanan file: <a href="{{ route('dosen.prodi.periode.index') }}" class="fw-bold">{{ \App\Support\FotoPeriode::formatUkuran($ukuranPenyimpanan) }}</a>
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('dosen.prodi.peserta.index') }}" class="btn btn-tinta btn-sm"><i class="bi bi-diagram-3 me-1"></i> Kelola peserta</a>
                <a href="{{ route('dosen.prodi.peserta.export') }}" class="btn btn-aksi btn-sm"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
            </div>
        </div>

        @if($sebaran->isEmpty())
            <div class="p-5 text-center text-muted">Belum ada topik pada periode aktif.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-stack">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Topik</th>
                            <th class="px-4 py-3">Dosen</th>
                            <th class="px-4 py-3" style="min-width: 200px;">Diterima / Kuota</th>
                            <th class="px-4 py-3 text-center">Menunggu review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sebaran as $t)
                            <tr>
                                <td class="px-4 fw-bold">{{ $t->nama_topik }}</td>
                                <td class="px-4 small" data-label="Dosen">{{ $t->dosen->nama ?? '-' }} <span class="text-muted">({{ $t->dosen->kode ?? '-' }})</span></td>
                                <td class="px-4" data-label="Diterima / Kuota">
                                    <div class="small fw-bold mb-1 tabular {{ $t->jumlah_diterima >= $t->limit_bimbingan ? 'text-danger' : '' }}">{{ $t->jumlah_diterima }} / {{ $t->limit_bimbingan }}</div>
                                    @include('partials.benang', ['terisi' => $t->jumlah_diterima, 'total' => $t->limit_bimbingan, 'angka' => false, 'label' => 'Diterima'])
                                </td>
                                <td class="px-4 text-center stack-inline" data-label="Menunggu review">
                                    @if($t->jumlah_menunggu > 0)
                                        <span class="chip chip-amber">{{ $t->jumlah_menunggu }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="fw-bold" style="background: var(--surface-2);">
                        <tr>
                            <td class="px-4" colspan="2">Total</td>
                            <td class="px-4 stack-inline tabular" data-label="Diterima / Kuota">{{ $sebaran->sum('jumlah_diterima') }} / {{ $sebaran->sum('limit_bimbingan') }}</td>
                            <td class="px-4 text-center stack-inline" data-label="Menunggu review">{{ $sebaran->sum('jumlah_menunggu') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>
@endif
@endsection
