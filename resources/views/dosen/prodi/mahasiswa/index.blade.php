@extends('dosen.layouts.app')

@section('title', 'Akun Mahasiswa')

@push('styles')
<style>
    .akun-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .impor { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 1.5rem; align-items: start; }
    .impor ol { padding-left: 1.1rem; margin: 0; color: var(--muted); font-size: 0.88rem; }
    .impor ol li + li { margin-top: 0.3rem; }
    .impor code { color: var(--pink-ink); background: var(--pink-soft); padding: 0.05rem 0.35rem; border-radius: 4px; font-size: 0.82em; }
    @media (max-width: 991.98px) { .impor { grid-template-columns: 1fr; } }
    .ringkas-akun { display: flex; flex-wrap: wrap; gap: 2rem; }
    #impor > summary::-webkit-details-marker { display: none; }
    #impor > summary:focus-visible { outline: 3px solid var(--green); outline-offset: 4px; border-radius: var(--r-sm); }
</style>
@endpush

@section('content')
<header class="page-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
    <div>
        <span class="eyebrow mb-2">Admin Prodi · pendaftaran {{ $registrasiDibuka ? 'dibuka' : 'ditutup' }}</span>
        <h1>Daftar Akun Mahasiswa</h1>
        <p>
            Impor daftar peserta Pra-TA, perbaiki data yang salah ketik, reset password, atau hapus akun yang tidak valid.
            @if($registrasiDibuka)
                Mahasiswa juga bisa mendaftar sendiri di <a href="{{ route('register') }}" target="_blank" rel="noopener" class="fw-bold">halaman registrasi</a>.
            @endif
        </p>
    </div>
    <div class="ringkas-akun flex-shrink-0">
        <div><div class="stat-angka">{{ $total }}</div><div class="stat-label">total akun</div></div>
        <div><div class="stat-angka" style="color: var(--green);">{{ $baruMingguIni }}</div><div class="stat-label">baru 7 hari</div></div>
    </div>
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
@endif

@if(session('import_dilewati'))
    <div class="alert alert-warning mb-4" role="status">
        <strong class="d-block mb-1">{{ count(session('import_dilewati')) }} baris dilewati saat impor</strong>
        <ul class="mb-0 ps-3 small">
            @foreach(array_slice(session('import_dilewati'), 0, 15) as $baris)
                <li>{{ $baris }}</li>
            @endforeach
            @if(count(session('import_dilewati')) > 15)
                <li>… dan {{ count(session('import_dilewati')) - 15 }} baris lainnya.</li>
            @endif
        </ul>
    </div>
@endif

<details class="kartu mb-4" id="impor" {{ $errors->has('file') || $total === 0 ? 'open' : '' }}>
    <summary class="d-flex align-items-center gap-3" style="cursor: pointer; list-style: none;">
        <span class="avatar-huruf flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.1rem; background: var(--green-soft); color: var(--green-ink);" aria-hidden="true"><i class="bi bi-file-earmark-arrow-up"></i></span>
        <div class="flex-grow-1">
            <h2 class="h4 mb-0">Impor akun dari Excel</h2>
            <div class="small text-muted">Buat akun sekaligus dari file rekap peserta Pra-TA (.xlsx atau .csv).</div>
        </div>
        <i class="bi bi-chevron-down text-muted" aria-hidden="true"></i>
    </summary>

    <div class="impor mt-4 pt-4 border-top">
        <div>
            <div class="stat-label mb-2">Cara kerja</div>
            <ol>
                <li>Baris judul berisi kolom <code>NIM</code>, <code>Nama</code>, dan <code>Kelas</code> (urutan bebas). Kolom lain seperti IPK diabaikan.</li>
                <li>Setiap NIM jadi akun baru: <strong>username = NIM</strong>, password awal <code>password</code>.</li>
                <li>Angkatan ditebak dari kode kelas (KR-48-01 → 2024).</li>
                <li>NIM yang sudah punya akun dilewati — aman diunggah ulang.</li>
                <li>Mahasiswa diminta mengganti password dan mengisi email setelah masuk.</li>
            </ol>
        </div>
        <form action="{{ route('dosen.prodi.mahasiswa.import') }}" method="POST" enctype="multipart/form-data" class="p-3 rounded-3" style="background: var(--surface-2);"
              onsubmit="return confirmSubmit(this, { title: 'Impor akun mahasiswa?', message: 'Akun baru dibuat untuk setiap NIM yang belum terdaftar, dengan password awal &quot;password&quot;.', confirmText: 'Ya, impor', confirmClass: 'btn-aksi', icon: 'bi-file-earmark-arrow-up', iconWrapClass: 'bg-success-subtle text-success' })">
            @csrf
            <label for="file" class="form-label">File peserta <span class="text-danger">*</span></label>
            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".xlsx,.csv" required>
            @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text mb-3">Maks 5 MB. Contoh: PraTA_2627-2.xlsx.</div>
            <button type="submit" class="btn btn-aksi w-100"><i class="bi bi-upload me-1"></i> Impor akun</button>
        </form>
    </div>
</details>

<form method="GET" action="{{ route('dosen.prodi.mahasiswa.index') }}" class="d-flex flex-column flex-sm-row gap-2 mb-3" role="search">
    <label for="q" class="visually-hidden">Cari akun</label>
    <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, NIM, username, atau email…">
    <div class="d-flex gap-2">
        <select name="angkatan" class="form-select" style="min-width: 185px;" aria-label="Filter angkatan">
            <option value="">Semua angkatan</option>
            @foreach($daftarAngkatan as $tahun)
                <option value="{{ $tahun }}" {{ (string) request('angkatan') === (string) $tahun ? 'selected' : '' }}>Angkatan {{ $tahun }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-tinta" aria-label="Cari"><i class="bi bi-search"></i></button>
        @if(request()->filled('q') || request()->filled('angkatan'))
            <a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="btn btn-light text-nowrap">Reset</a>
        @endif
    </div>
</form>

<div class="kartu p-0 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-stack">
            <thead>
                <tr>
                    <th class="px-3 py-3 ps-4" style="min-width: 220px;">Mahasiswa</th>
                    <th class="px-3 py-3" style="min-width: 220px;">Kontak & login</th>
                    <th class="px-3 py-3">Status topik</th>
                    <th class="px-3 py-3 text-nowrap">Terdaftar</th>
                    <th class="px-3 py-3 pe-4 text-end"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $mhs)
                    @php
                        $dibimbing = $mhs->applications->firstWhere('status', 'APPROVED');
                        $menunggu = $mhs->applications->firstWhere('status', 'APPLIED');
                        $emailSementara = \App\Support\ImportMahasiswa::pakaiEmailSementara($mhs->email);
                        $pesanHapus = 'Akun ' . $mhs->nama . ' (' . $mhs->nim . ') akan dihapus permanen beserta ' . $mhs->projects_count . ' karya portofolio, semua fotonya, dan pengajuan topiknya.';
                        if ($dibimbing) {
                            $pesanHapus .= ' Mahasiswa ini sedang dibimbing di topik "' . ($dibimbing->topik->nama_topik ?? '-') . '"; kuota topik tersebut akan dikembalikan.';
                        }
                        $pesanHapus .= ' Tindakan ini tidak dapat dibatalkan.';
                    @endphp
                    <tr>
                        <td class="px-3 ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($mhs->visual_path)
                                    <img src="{{ asset('storage/' . $mhs->visual_path) }}" alt="" class="akun-avatar" loading="lazy" decoding="async">
                                @else
                                    <span class="avatar-huruf" style="width: 40px; height: 40px; font-size: 1rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($mhs->nama, 0, 1)) }}</span>
                                @endif
                                <div style="min-width: 0;">
                                    <div class="fw-bold">{{ $mhs->nama }}</div>
                                    <div class="small text-muted tabular">{{ $mhs->nim }}</div>
                                    <div class="small text-muted"><span class="text-nowrap">{{ $mhs->kelas ?? '-' }}</span> &middot; <span class="text-nowrap">Angkatan {{ $mhs->angkatan ?? '-' }}</span></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 small" data-label="Kontak & login">
                            @if($emailSementara)
                                <div class="text-muted fst-italic"><i class="bi bi-envelope me-1"></i>Email belum diisi</div>
                            @else
                                @php [$emailNama, $emailDomain] = array_pad(explode('@', $mhs->email, 2), 2, null); @endphp
                                <div class="text-break"><i class="bi bi-envelope text-muted me-1"></i>{{ $emailNama }}@if($emailDomain)<wbr>&#64;{{ $emailDomain }}@endif</div>
                            @endif
                            <div><i class="bi bi-whatsapp text-muted me-1"></i>{{ $mhs->no_tlp ?: '-' }}</div>
                            <div><i class="bi bi-person text-muted me-1"></i><code class="text-body">{{ $mhs->username }}</code></div>
                        </td>
                        <td class="px-3 small" data-label="Status topik">
                            @if($dibimbing)
                                <span class="chip chip-hijau">Dibimbing</span>
                                <div class="text-muted mt-1">{{ $dibimbing->topik->nama_topik ?? '-' }} &middot; {{ $dibimbing->topik->dosen->nama ?? '-' }}</div>
                            @elseif($menunggu)
                                <span class="chip chip-amber">Menunggu review</span>
                                <div class="text-muted mt-1">{{ $menunggu->topik->nama_topik ?? '-' }}</div>
                            @else
                                <span class="chip">Belum mendaftar</span>
                            @endif
                            <div class="text-muted mt-1">{{ $mhs->projects_count }} karya portofolio</div>
                        </td>
                        <td class="px-3 small text-muted stack-inline text-nowrap tabular" data-label="Terdaftar">
                            {{ $mhs->created_at ? $mhs->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="px-3 pe-4 text-end stack-actions">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id) }}" class="btn btn-sm btn-light text-nowrap flex-fill flex-sm-grow-0">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('dosen.prodi.mahasiswa.destroy', $mhs->mahasiswa_id) }}" method="POST" class="flex-fill flex-sm-grow-0"
                                      onsubmit="return confirmSubmit(this, { title: 'Hapus akun mahasiswa?', message: {{ Js::from($pesanHapus) }}, confirmText: 'Ya, hapus akun', icon: 'bi-person-x' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap w-100">
                                        <i class="bi bi-trash3 me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            {{ request()->filled('q') || request()->filled('angkatan') ? 'Tidak ada akun yang cocok dengan pencarian.' : 'Belum ada akun mahasiswa. Impor daftar peserta lewat kartu di atas.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    {{ $mahasiswa->links('pagination::bootstrap-5') }}
</div>
@endsection
