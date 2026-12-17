@extends('dosen.layouts.app')

@section('title', 'Akun Mahasiswa')

@section('content')
<style>
    .page-header { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 2.5rem; border-radius: 24px; border: 1px solid #ffffff; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); margin-bottom: 2rem; }
    .stat-mini { border: 1px solid #e2e8f0; border-radius: 18px; background: #ffffff; padding: 1.1rem 1.4rem; height: 100%; }
    .stat-mini .angka { font-size: 1.7rem; font-weight: 900; line-height: 1.1; }
    .akun-avatar { width: 40px; height: 40px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }
    .akun-avatar-huruf { width: 40px; height: 40px; border-radius: 12px; background: #0f172a; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; }
    @media (max-width: 575.98px) {
        .page-header { padding: 1.5rem; border-radius: 20px; margin-bottom: 1.5rem; }
        .stat-mini { padding: 0.9rem 1rem; }
        .stat-mini .angka { font-size: 1.4rem; }
    }
</style>

<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
        <span class="badge bg-dark text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">MODUL PRODI</span>
        <span class="badge {{ $registrasiDibuka ? 'bg-success-subtle text-success border border-success' : 'bg-white text-secondary border' }} px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
            PENDAFTARAN {{ $registrasiDibuka ? 'DIBUKA' : 'DITUTUP' }}
        </span>
    </div>
    <h2 class="fw-black text-dark mb-1" style="font-weight: 900;">Akun Mahasiswa</h2>
    <p class="text-muted mb-0 fw-medium">
        Perbaiki data yang salah ketik, reset password, atau hapus akun yang tidak valid.
        @if($registrasiDibuka)
            Mahasiswa bisa mendaftar sendiri di <a href="{{ route('register') }}" target="_blank" rel="noopener" class="fw-bold text-dark">halaman registrasi</a>.
        @endif
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success bg-success-subtle border-success border-2 p-3 rounded-4 mb-4 d-flex align-items-center">
        <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i>
        <div class="fw-bold text-success-emphasis">{{ session('success') }}</div>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="small text-muted fw-bold text-uppercase">Total Akun</div>
            <div class="angka text-dark">{{ $total }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="small text-muted fw-bold text-uppercase">Baru 7 Hari</div>
            <div class="angka text-primary">{{ $baruMingguIni }}</div>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('dosen.prodi.mahasiswa.index') }}" class="d-flex flex-column flex-sm-row gap-2 mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill" placeholder="Cari nama, NIM, username, atau email...">
    <div class="d-flex gap-2">
        <select name="angkatan" class="form-select rounded-pill" style="min-width: 185px;" aria-label="Filter angkatan">
            <option value="">Semua angkatan</option>
            @foreach($daftarAngkatan as $tahun)
                <option value="{{ $tahun }}" {{ (string) request('angkatan') === (string) $tahun ? 'selected' : '' }}>Angkatan {{ $tahun }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark rounded-pill px-3" aria-label="Cari"><i class="bi bi-search"></i></button>
        @if(request()->filled('q') || request()->filled('angkatan'))
            <a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="btn btn-light border rounded-pill px-3 text-nowrap">Reset</a>
        @endif
    </div>
</form>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-stack">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th class="px-3 py-3 ps-4" style="min-width: 210px;">Mahasiswa</th>
                    <th class="px-3 py-3" style="min-width: 220px;">Kontak & Login</th>
                    <th class="px-3 py-3">Status Topik</th>
                    <th class="px-3 py-3 text-nowrap">Terdaftar</th>
                    <th class="px-3 py-3 pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $mhs)
                    @php
                        $dibimbing = $mhs->applications->firstWhere('status', 'APPROVED');
                        $menunggu = $mhs->applications->firstWhere('status', 'APPLIED');
                        $pesanHapus = 'Akun ' . $mhs->nama . ' (' . $mhs->nim . ') akan dihapus permanen beserta ' . $mhs->projects_count . ' proyek portofolio, semua fotonya, dan pengajuan topiknya.';
                        if ($dibimbing) {
                            $pesanHapus .= ' Mahasiswa ini sedang dibimbing di topik "' . ($dibimbing->topik->nama_topik ?? '-') . '"; kuota topik tersebut akan dikembalikan.';
                        }
                        $pesanHapus .= ' Tindakan ini tidak dapat dibatalkan.';
                    @endphp
                    <tr>
                        <td class="px-3 ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($mhs->visual_path)
                                    <img src="{{ asset('storage/' . $mhs->visual_path) }}" alt="" class="akun-avatar border">
                                @else
                                    <div class="akun-avatar-huruf">{{ strtoupper(substr($mhs->nama, 0, 1)) }}</div>
                                @endif
                                <div style="min-width: 0;">
                                    <div class="fw-bold text-dark">{{ $mhs->nama }}</div>
                                    <div class="small text-muted">{{ $mhs->nim }}</div>
                                    <div class="small text-muted"><span class="text-nowrap">{{ $mhs->kelas ?? '-' }}</span> &middot; <span class="text-nowrap">Angkatan {{ $mhs->angkatan ?? '-' }}</span></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 small" data-label="Kontak & Login">
                            @php [$emailNama, $emailDomain] = array_pad(explode('@', $mhs->email, 2), 2, null); @endphp
                            <div class="text-break"><i class="bi bi-envelope text-muted me-1"></i>{{ $emailNama }}@if($emailDomain)<wbr>&#64;{{ $emailDomain }}@endif</div>
                            <div><i class="bi bi-whatsapp text-muted me-1"></i>{{ $mhs->no_tlp ?: '-' }}</div>
                            <div><i class="bi bi-person text-muted me-1"></i><code class="text-dark">{{ $mhs->username }}</code></div>
                        </td>
                        <td class="px-3 small" data-label="Status Topik">
                            @if($dibimbing)
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill">Dibimbing</span>
                                <div class="text-muted mt-1">{{ $dibimbing->topik->nama_topik ?? '-' }} &middot; {{ $dibimbing->topik->dosen->nama ?? '-' }}</div>
                            @elseif($menunggu)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill">Menunggu review</span>
                                <div class="text-muted mt-1">{{ $menunggu->topik->nama_topik ?? '-' }}</div>
                            @else
                                <span class="badge bg-light text-secondary border rounded-pill">Belum mendaftar</span>
                            @endif
                            <div class="text-muted mt-1">{{ $mhs->projects_count }} proyek portofolio</div>
                        </td>
                        <td class="px-3 small text-muted stack-inline text-nowrap" data-label="Terdaftar">
                            {{ $mhs->created_at ? $mhs->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="px-3 pe-4 text-end stack-actions">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-bold text-nowrap flex-fill flex-sm-grow-0">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('dosen.prodi.mahasiswa.destroy', $mhs->mahasiswa_id) }}" method="POST" class="flex-fill flex-sm-grow-0"
                                      onsubmit="return confirmSubmit(this, { title: 'Hapus Akun Mahasiswa?', message: {{ Js::from($pesanHapus) }}, confirmText: 'Ya, Hapus Akun', icon: 'bi-person-x-fill' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold text-nowrap w-100">
                                        <i class="bi bi-trash3 me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            {{ request()->filled('q') || request()->filled('angkatan') ? 'Tidak ada akun yang cocok dengan pencarian.' : 'Belum ada akun mahasiswa.' }}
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
