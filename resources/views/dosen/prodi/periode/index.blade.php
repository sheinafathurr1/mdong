@extends('dosen.layouts.app')

@section('title', 'Setting Periode')

@push('styles')
<style>
    .saklar .form-check-input { width: 2.8em; height: 1.5em; cursor: pointer; margin: 0; }
    .saklar .form-check-input:checked { background-color: var(--green); border-color: var(--green); }
    .saklar .form-check-input:focus { box-shadow: 0 0 0 0.2rem rgba(44, 122, 91, 0.25); border-color: var(--green); }
    .saklar { display: inline-flex; align-items: center; gap: 0.6rem; min-height: 44px; }
    .saklar .teks { font-size: 0.78rem; font-weight: 750; letter-spacing: 0.04em; }
    .lini-waktu { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 600; white-space: nowrap; }
    .lini-waktu .garis { flex: 0 0 28px; border-top: 1px dashed var(--border-strong); }
    .btn-ikon { width: 40px; height: 40px; display: inline-grid; place-items: center; padding: 0; }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow mb-2">Admin Prodi</span>
        <h1>Periode akademik</h1>
        <p>Jendela waktu pendaftaran Pra-TA. Periode yang dinyalakan dan sedang berjalan menjadi periode aktif.</p>
    </div>
    <button class="btn btn-aksi flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahPeriode">
        <i class="bi bi-plus-lg me-1"></i> Buat periode baru
    </button>
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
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

<section class="kartu p-0 overflow-hidden mb-4" aria-label="Daftar periode">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-stack">
            <thead>
                <tr>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Rentang waktu</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Saklar</th>
                    <th class="px-4 py-3 text-end"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse($periodes as $periode)
                    @php
                        $now = \Carbon\Carbon::now();
                        $start = \Carbon\Carbon::parse($periode->start_date);
                        $end = \Carbon\Carbon::parse($periode->end_date);
                        if (!$periode->is_active) { $status = 'Non-aktif'; $chip = 'chip-pink'; }
                        elseif ($now->between($start, $end)) { $status = 'Aktif'; $chip = 'chip-hijau'; }
                        elseif ($now->lt($start)) { $status = 'Mendatang'; $chip = 'chip-amber'; }
                        else { $status = 'Selesai'; $chip = ''; }
                    @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-bold">{{ $periode->nama_kode }}</div>
                            @if($loop->first && $periodes->onFirstPage())
                                <span class="small" style="color: var(--pink);"><span class="sparkle"></span> Terbaru</span>
                            @else
                                <span class="small text-muted">Riwayat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3" data-label="Rentang waktu">
                            <span class="lini-waktu tabular">{{ $start->format('d M Y') }} <span class="garis" aria-hidden="true"></span> {{ $end->format('d M Y') }}</span>
                        </td>
                        <td class="px-4 py-3 stack-inline" data-label="Status">
                            <span class="chip {{ $chip }}">{{ $status }}</span>
                        </td>
                        <td class="px-4 py-3 stack-inline" data-label="Saklar">
                            <form action="{{ route('dosen.prodi.periode.toggle', $periode->periode_id) }}" method="POST" class="m-0">
                                @csrf @method('PATCH')
                                <label class="form-check form-switch saklar p-0 m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" {{ $periode->is_active ? 'checked' : '' }} aria-label="Nyalakan periode {{ $periode->nama_kode }}">
                                    <span class="teks {{ $periode->is_active ? 'text-success' : 'text-muted' }}">{{ $periode->is_active ? 'ON' : 'OFF' }}</span>
                                </label>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-end stack-actions">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-light btn-ikon" data-bs-toggle="modal" data-bs-target="#modalEditPeriode-{{ $periode->periode_id }}" title="Edit periode" aria-label="Edit periode {{ $periode->nama_kode }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('dosen.prodi.periode.destroy', $periode->periode_id) }}" method="POST" onsubmit="return confirmSubmit(this, { title: 'Hapus periode ini?', message: 'Topik dan bimbingan yang terhubung ke periode ini bisa ikut rusak. Tindakan ini tidak bisa dibatalkan.', confirmText: 'Ya, hapus permanen', icon: 'bi-exclamation-octagon' })">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-ikon" title="Hapus permanen" aria-label="Hapus periode {{ $periode->nama_kode }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada periode akademik. Buat periode pertama untuk membuka Pra-TA.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mb-5">
    {{ $periodes->links('pagination::bootstrap-5') }}
</div>

@foreach($periodes as $periode)
    <div class="modal fade" id="modalEditPeriode-{{ $periode->periode_id }}" tabindex="-1" aria-labelledby="judulEdit-{{ $periode->periode_id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title font-display fs-4" id="judulEdit-{{ $periode->periode_id }}">Edit periode</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('dosen.prodi.periode.update', $periode->periode_id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="nama_kode_{{ $periode->periode_id }}">Nama / kode periode</label>
                            <input type="text" class="form-control" id="nama_kode_{{ $periode->periode_id }}" name="nama_kode" value="{{ $periode->nama_kode }}" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="start_{{ $periode->periode_id }}">Tanggal mulai</label>
                                <input type="date" class="form-control" id="start_{{ $periode->periode_id }}" name="start_date" value="{{ $periode->start_date }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="end_{{ $periode->periode_id }}">Tanggal akhir</label>
                                <input type="date" class="form-control" id="end_{{ $periode->periode_id }}" name="end_date" value="{{ $periode->end_date }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-aksi px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- ============ PENYIMPANAN FOTO ============ --}}
<section class="kartu p-0 overflow-hidden mb-4" aria-labelledby="judul-penyimpanan">
    <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 border-bottom">
        <div>
            <h2 id="judul-penyimpanan" class="h3 mb-1">Penyimpanan File Upload</h2>
            <p class="text-muted small mb-0" style="max-width: 62ch;">Foto otomatis dikompres saat diunggah. Setelah periode selesai, foto karya mahasiswa yang sudah diterima bisa dibersihkan — judul, teknik, dan narasinya tetap tersimpan.</p>
        </div>
        <div class="text-md-end flex-shrink-0">
            <div class="stat-label">Total terpakai</div>
            <div class="stat-angka" style="font-size: 2.2rem;">{{ \App\Support\FotoPeriode::formatUkuran($penyimpanan['total']) }}</div>
        </div>
    </div>

    @if($penyimpanan['folder'])
        <div class="px-4 pt-3 d-flex flex-wrap gap-2">
            @php
                $labelFolder = ['foto-proyek' => 'Foto karya', 'thumbnail-proyek' => 'Foto karya (lama)', 'profil-mahasiswa' => 'Foto profil mahasiswa', 'profil-dosen' => 'Foto profil dosen', 'topik-presentasi' => 'Slide topik'];
            @endphp
            @foreach($penyimpanan['folder'] as $folder => $ukuran)
                <span class="chip">{{ $labelFolder[$folder] ?? $folder }} · {{ \App\Support\FotoPeriode::formatUkuran($ukuran) }}</span>
            @endforeach
        </div>
    @endif

    <div class="table-responsive mt-3">
        <table class="table align-middle mb-0 table-stack">
            <thead>
                <tr>
                    <th class="px-4 py-3">Periode selesai</th>
                    <th class="px-4 py-3">Berakhir</th>
                    <th class="px-4 py-3">Foto karya mahasiswa diterima</th>
                    <th class="px-4 py-3 text-end"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse($periodeSelesai as $row)
                    <tr>
                        <td class="px-4 fw-bold">{{ $row['periode']->nama_kode }}</td>
                        <td class="px-4 small stack-inline tabular" data-label="Berakhir">{{ \Carbon\Carbon::parse($row['periode']->end_date)->format('d M Y') }}</td>
                        <td class="px-4 small stack-inline tabular" data-label="Foto diterima">{{ $row['jumlah'] }} foto &middot; {{ \App\Support\FotoPeriode::formatUkuran($row['ukuran']) }}</td>
                        <td class="px-4 text-end stack-actions">
                            @if($row['jumlah'] > 0)
                                <form action="{{ route('dosen.prodi.periode.bersihkan-foto', $row['periode']->periode_id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirmSubmit(this, { title: 'Bersihkan foto periode ini?', message: {{ Js::from($row['jumlah'] . ' foto karya mahasiswa periode ' . $row['periode']->nama_kode . ' akan dihapus permanen. Judul, teknik, dan narasi karya tetap tersimpan.') }}, confirmText: 'Ya, bersihkan', icon: 'bi-trash3' })">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3 me-1"></i> Bersihkan foto</button>
                                </form>
                            @else
                                <span class="small text-muted fst-italic">Sudah bersih</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada periode yang sudah berakhir.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalTambahPeriode" tabindex="-1" aria-labelledby="judulTambahPeriode" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title font-display fs-4" id="judulTambahPeriode">Buat periode baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('dosen.prodi.periode.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="nama_kode_baru">Nama / kode periode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kode_baru" name="nama_kode" placeholder="Contoh: Ganjil 2026/2027" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="start_baru">Tanggal mulai <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_baru" name="start_date" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="end_baru">Tanggal berakhir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_baru" name="end_date" required>
                        </div>
                    </div>
                    <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle me-1"></i> Periode aktif ditentukan otomatis dari rentang tanggal. Saklar ON/OFF bisa dimatikan manual kapan saja.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-aksi px-4">Buat periode</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
