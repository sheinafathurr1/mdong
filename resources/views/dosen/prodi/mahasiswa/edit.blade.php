@extends('dosen.layouts.app')

@section('title', 'Edit Akun Mahasiswa')

@section('content')
<style>
    .akun-card { border: 1px solid #e2e8f0; border-radius: 20px; background: #ffffff; }
    .akun-card .card-body { padding: 1.75rem; }
    .akun-avatar-lg { width: 64px; height: 64px; border-radius: 18px; object-fit: cover; flex-shrink: 0; }
    .akun-avatar-lg-huruf { width: 64px; height: 64px; border-radius: 18px; background: #0f172a; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.5rem; flex-shrink: 0; }
    .form-label { font-weight: 700; font-size: 0.85rem; color: #334155; }
    .form-control, .form-select { border-radius: 12px; padding: 0.65rem 0.9rem; }
    .text-uppercase::placeholder { text-transform: none; }
    .password-wrap { position: relative; }
    .password-wrap .form-control { padding-right: 2.8rem; }
    .password-wrap .form-control.is-invalid { background-image: none; }
    .password-wrap .toggle-pass { position: absolute; top: 50%; right: 0.6rem; transform: translateY(-50%); border: 0; background: transparent; color: #64748b; padding: 0.25rem 0.4rem; }
    .riwayat-item { border: 1px solid #e2e8f0; border-radius: 14px; padding: 0.75rem 1rem; }
    .zona-bahaya { border: 1px solid #fecaca; background: #fff7f7; }
    @media (max-width: 575.98px) {
        .akun-card .card-body { padding: 1.25rem; }
    }
</style>

<a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="btn btn-light border rounded-pill px-3 fw-bold mb-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar akun
</a>

@if(session('success'))
    <div class="alert alert-success bg-success-subtle border-success border-2 p-3 rounded-4 mb-4 d-flex align-items-center">
        <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i>
        <div class="fw-bold text-success-emphasis">{{ session('success') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger bg-danger-subtle border-danger border-2 p-3 rounded-4 mb-4 d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill fs-5 me-3 text-danger"></i>
        <div class="fw-bold text-danger-emphasis">Ada isian yang perlu diperbaiki. Periksa kolom yang ditandai merah.</div>
    </div>
@endif

@php
    $dibimbing = $mahasiswa->applications->firstWhere('status', 'APPROVED');
    $labelStatus = [
        'APPLIED' => ['Menunggu review', 'bg-warning-subtle text-warning-emphasis border-warning'],
        'APPROVED' => ['Diterima', 'bg-success-subtle text-success border-success'],
        'REJECTED' => ['Ditolak', 'bg-danger-subtle text-danger border-danger'],
    ];
@endphp

<div class="row g-4">
    <div class="col-lg-4 order-lg-2">
        <div class="card akun-card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($mahasiswa->visual_path)
                        <img src="{{ asset('storage/' . $mahasiswa->visual_path) }}" alt="" class="akun-avatar-lg border">
                    @else
                        <div class="akun-avatar-lg-huruf">{{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}</div>
                    @endif
                    <div style="min-width: 0;">
                        <h5 class="fw-bold text-dark mb-0 text-break">{{ $mahasiswa->nama }}</h5>
                        <div class="small text-muted">{{ $mahasiswa->nim }} &middot; {{ $mahasiswa->program_studi }}</div>
                    </div>
                </div>

                <ul class="list-unstyled small mb-3">
                    <li class="mb-1"><i class="bi bi-calendar-plus text-muted me-2"></i>Terdaftar {{ $mahasiswa->created_at ? $mahasiswa->created_at->format('d M Y, H:i') : '-' }}</li>
                    <li class="mb-1"><i class="bi bi-images text-muted me-2"></i>{{ $mahasiswa->projects_count }} proyek portofolio</li>
                    @if($dibimbing)
                        <li class="mb-1 text-success fw-bold"><i class="bi bi-patch-check-fill me-2"></i>Dibimbing {{ $dibimbing->topik->dosen->nama ?? '-' }}</li>
                    @endif
                </ul>

                <h6 class="fw-bold text-dark small text-uppercase mb-2">Riwayat Pengajuan</h6>
                @forelse($mahasiswa->applications as $app)
                    @php [$teks, $kelas] = $labelStatus[$app->status] ?? [$app->status, 'bg-light text-secondary']; @endphp
                    <div class="riwayat-item mb-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="fw-bold small text-dark" style="min-width: 0;">{{ $app->topik->nama_topik ?? 'Topik dihapus' }}</div>
                            <span class="badge border rounded-pill {{ $kelas }} flex-shrink-0">{{ $teks }}</span>
                        </div>
                        <div class="small text-muted">
                            {{ $app->topik->dosen->nama ?? '-' }}
                            @if($app->tanggal_submit)
                                &middot; {{ \Carbon\Carbon::parse($app->tanggal_submit)->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">Belum pernah mengajukan topik.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8 order-lg-1">
        <div class="card akun-card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-person-lines-fill me-2"></i>Data Akun</h5>
                <p class="small text-muted mb-4">Gunakan untuk memperbaiki salah ketik saat registrasi. Username dan email dipakai untuk login.</p>

                <form action="{{ route('dosen.prodi.mahasiswa.update', $mahasiswa->mahasiswa_id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" class="form-control @error('nama') is-invalid @enderror" required maxlength="100">
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" inputmode="numeric" class="form-control @error('nim') is-invalid @enderror" required maxlength="15">
                            @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <select id="angkatan" name="angkatan" class="form-select @error('angkatan') is-invalid @enderror" required>
                                @foreach($daftarAngkatan as $tahun)
                                    <option value="{{ $tahun }}" {{ (string) old('angkatan', $mahasiswa->angkatan) === (string) $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                                @endforeach
                            </select>
                            @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $mahasiswa->kelas) }}" class="form-control text-uppercase @error('kelas') is-invalid @enderror" required maxlength="20" placeholder="Contoh: KR-46-01">
                            @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="no_tlp" class="form-label">No. WhatsApp <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="tel" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $mahasiswa->no_tlp) }}" inputmode="tel" class="form-control @error('no_tlp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                            @error('no_tlp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email) }}" class="form-control @error('email') is-invalid @enderror" required maxlength="255">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username', $mahasiswa->username) }}" autocapitalize="none" spellcheck="false" class="form-control @error('username') is-invalid @enderror" required maxlength="50">
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-grid d-sm-flex justify-content-sm-end mt-4">
                        <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card akun-card shadow-sm mb-4" id="reset-password">
            <div class="card-body">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-key-fill me-2"></i>Reset Password</h5>
                <p class="small text-muted mb-4">Untuk mahasiswa yang lupa password. Password lama langsung tidak berlaku. Sampaikan password baru secara pribadi, lalu minta mahasiswa menggantinya di menu Profil.</p>

                <form action="{{ route('dosen.prodi.mahasiswa.password', $mahasiswa->mahasiswa_id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <div class="password-wrap">
                                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password" class="form-control @error('password_baru') is-invalid @enderror" required minlength="8" maxlength="72">
                                <button type="button" class="toggle-pass" data-toggle-pass="password_baru" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            </div>
                            @error('password_baru')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="password_baru_confirmation" class="form-label">Ulangi Password Baru</label>
                            <div class="password-wrap">
                                <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" autocomplete="new-password" class="form-control" required minlength="8" maxlength="72">
                                <button type="button" class="toggle-pass" data-toggle-pass="password_baru_confirmation" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4 fw-bold" id="buatPasswordAcak">
                            <i class="bi bi-shuffle me-1"></i> Buat Acak
                        </button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card akun-card zona-bahaya mb-4">
            <div class="card-body">
                <h5 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Hapus Akun</h5>
                <p class="small text-muted mb-3">
                    Menghapus akun beserta {{ $mahasiswa->projects_count }} proyek portofolio, semua foto, dan seluruh pengajuan topiknya.
                    Kuota topik yang sedang dipakai mahasiswa ini akan dikembalikan. Tidak dapat dibatalkan.
                </p>
                @php
                    $pesanHapus = 'Akun ' . $mahasiswa->nama . ' (' . $mahasiswa->nim . ') akan dihapus permanen beserta portofolio dan pengajuan topiknya.';
                    if ($dibimbing) {
                        $pesanHapus .= ' Mahasiswa ini sedang dibimbing di topik "' . ($dibimbing->topik->nama_topik ?? '-') . '"; kuota topik tersebut akan dikembalikan.';
                    }
                    $pesanHapus .= ' Tindakan ini tidak dapat dibatalkan.';
                @endphp
                <form action="{{ route('dosen.prodi.mahasiswa.destroy', $mahasiswa->mahasiswa_id) }}" method="POST"
                      onsubmit="return confirmSubmit(this, { title: 'Hapus Akun Mahasiswa?', message: {{ Js::from($pesanHapus) }}, confirmText: 'Ya, Hapus Akun', icon: 'bi-person-x-fill' })">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-trash3 me-1"></i> Hapus Akun Ini
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePass);
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            btn.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    document.getElementById('buatPasswordAcak').addEventListener('click', function () {
        // Tanpa karakter mirip (0/O, 1/l/I) supaya mudah didiktekan ke mahasiswa
        var huruf = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        var acak = new Uint32Array(10);
        window.crypto.getRandomValues(acak);
        var hasil = Array.from(acak, function (n) { return huruf[n % huruf.length]; }).join('');

        ['password_baru', 'password_baru_confirmation'].forEach(function (id) {
            var input = document.getElementById(id);
            input.value = hasil;
            input.type = 'text';
        });
        document.querySelectorAll('[data-toggle-pass] i').forEach(function (ikon) { ikon.className = 'bi bi-eye-slash'; });
    });
</script>
@endsection
