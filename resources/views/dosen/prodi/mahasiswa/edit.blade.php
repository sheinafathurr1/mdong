@extends('dosen.layouts.app')

@section('title', 'Edit Akun Mahasiswa')

@section('content')
@push('styles')
<style>
    .akun-avatar-lg { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .text-uppercase::placeholder { text-transform: none; }
    .password-wrap { position: relative; }
    .password-wrap .form-control { padding-right: 3rem; }
    .password-wrap .form-control.is-invalid { background-image: none; }
    .password-wrap .toggle-pass { position: absolute; top: 50%; right: 0.25rem; transform: translateY(-50%); border: 0; background: transparent; color: var(--muted); width: 44px; height: 44px; border-radius: var(--r-sm); }
    .password-wrap .toggle-pass:hover { color: var(--text); }
    .password-wrap .toggle-pass:focus-visible { outline: 3px solid var(--green); outline-offset: -3px; }
    .riwayat-item { border: 1px solid var(--ink-3); border-radius: var(--r-md); padding: 0.75rem 0.9rem; background: var(--ink-2); }
    .riwayat-item + .riwayat-item { margin-top: 0.5rem; }
    .zona-bahaya { border-color: #e7b9b5 !important; background: #fbf1ee !important; }
</style>
@endpush

<a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke daftar akun</a>

<header class="page-header">
    <span class="eyebrow mb-2">Admin Prodi · akun mahasiswa</span>
    <h1>Edit akun</h1>
    <p>Perbaiki data yang salah ketik, reset password, atau hapus akun.</p>
</header>

@if(session('success'))
    <div class="alert alert-success mb-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4 d-flex gap-2 align-items-start" role="alert"><i class="bi bi-exclamation-triangle mt-1"></i><div>Ada isian yang perlu diperbaiki. Periksa kolom yang ditandai merah.</div></div>
@endif

@php
    $dibimbing = $mahasiswa->applications->firstWhere('status', 'APPROVED');
    $labelStatus = [
        'APPLIED' => ['Menunggu review', 'chip-amber'],
        'APPROVED' => ['Diterima', 'chip-hijau'],
        'REJECTED' => ['Ditolak', 'chip-pink'],
    ];
@endphp

<div class="row g-4">
    <div class="col-lg-4 order-lg-2">
        <aside class="panel-tinta p-4 mb-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($mahasiswa->visual_path)
                        <img src="{{ asset('storage/' . $mahasiswa->visual_path) }}" alt="" class="akun-avatar-lg">
                    @else
                        <span class="avatar-huruf" style="width: 64px; height: 64px; font-size: 1.6rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($mahasiswa->nama, 0, 1)) }}</span>
                    @endif
                    <div style="min-width: 0;">
                        <h2 class="h5 mb-0 text-break">{{ $mahasiswa->nama }}</h2>
                        <div class="small tabular" style="color: var(--ink-muted);">{{ $mahasiswa->nim }} &middot; {{ $mahasiswa->program_studi }}</div>
                    </div>
                </div>

                <ul class="list-unstyled small mb-4" style="color: var(--ink-text);">
                    <li class="mb-1"><i class="bi bi-calendar-plus me-2" style="color: var(--ink-muted);"></i>Terdaftar {{ $mahasiswa->created_at ? $mahasiswa->created_at->format('d M Y, H:i') : '-' }}</li>
                    <li class="mb-1"><i class="bi bi-images me-2" style="color: var(--ink-muted);"></i>{{ $mahasiswa->projects_count }} karya portofolio</li>
                    @if($dibimbing)
                        <li class="mb-1 fw-bold" style="color: var(--mint);"><i class="bi bi-patch-check me-2"></i>Dibimbing {{ $dibimbing->topik->dosen->nama ?? '-' }}</li>
                    @endif
                </ul>

                <span class="eyebrow mb-2">Riwayat pengajuan</span>
                @forelse($mahasiswa->applications as $app)
                    @php [$teks, $kelas] = $labelStatus[$app->status] ?? [$app->status, 'bg-light text-secondary']; @endphp
                    <div class="riwayat-item">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="fw-bold small" style="min-width: 0;">{{ $app->topik->nama_topik ?? 'Topik dihapus' }}</div>
                            <span class="chip {{ $kelas }} flex-shrink-0">{{ $teks }}</span>
                        </div>
                        <div class="small" style="color: var(--ink-muted);">
                            {{ $app->topik->dosen->nama ?? '-' }}
                            @if($app->tanggal_submit)
                                &middot; {{ \Carbon\Carbon::parse($app->tanggal_submit)->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="small mb-0" style="color: var(--ink-muted);">Belum pernah mengajukan topik.</p>
                @endforelse
        </aside>
    </div>

    <div class="col-lg-8 order-lg-1">
        <section class="kartu mb-4" aria-labelledby="judul-data-akun">
                <h2 id="judul-data-akun" class="h4 mb-1">Data akun</h2>
                <p class="small text-muted mb-4">Untuk memperbaiki salah ketik. Mahasiswa masuk dengan NIM atau username.</p>

                <form action="{{ route('dosen.prodi.mahasiswa.update', $mahasiswa->mahasiswa_id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nama" class="form-label">Nama lengkap</label>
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
                            <label for="no_tlp" class="form-label">Nomor WhatsApp <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="tel" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $mahasiswa->no_tlp) }}" inputmode="tel" class="form-control @error('no_tlp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                            @error('no_tlp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email) }}" class="form-control @error('email') is-invalid @enderror" required maxlength="255">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(\App\Support\ImportMahasiswa::pakaiEmailSementara($mahasiswa->email))
                                <div class="form-text">Masih email sementara hasil impor. Mahasiswa bisa menggantinya di Pengaturan Akun.</div>
                            @endif
                        </div>

                        <div class="col-sm-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username', $mahasiswa->username) }}" autocapitalize="none" spellcheck="false" class="form-control @error('username') is-invalid @enderror" required maxlength="50">
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-grid d-sm-flex justify-content-sm-end pt-4 mt-4 border-top">
                        <button type="submit" class="btn btn-aksi">Simpan perubahan</button>
                    </div>
                </form>
        </section>

        <section class="kartu mb-4" id="reset-password" aria-labelledby="judul-reset">
                <h2 id="judul-reset" class="h4 mb-1">Reset password</h2>
                <p class="small text-muted mb-4">Untuk mahasiswa yang lupa password. Password lama langsung tidak berlaku. Sampaikan password baru secara pribadi, lalu minta mahasiswa menggantinya di Pengaturan Akun.</p>

                <form action="{{ route('dosen.prodi.mahasiswa.password', $mahasiswa->mahasiswa_id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="password_baru" class="form-label">Password baru</label>
                            <div class="password-wrap">
                                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password" class="form-control @error('password_baru') is-invalid @enderror" required minlength="8" maxlength="72">
                                <button type="button" class="toggle-pass" data-toggle-pass="password_baru" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            </div>
                            @error('password_baru')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="password_baru_confirmation" class="form-label">Ulangi password baru</label>
                            <div class="password-wrap">
                                <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" autocomplete="new-password" class="form-control" required minlength="8" maxlength="72">
                                <button type="button" class="toggle-pass" data-toggle-pass="password_baru_confirmation" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pt-4 mt-4 border-top">
                        <button type="button" class="btn btn-light" id="buatPasswordAcak">
                            <i class="bi bi-shuffle me-1"></i> Buat acak
                        </button>
                        <button type="submit" class="btn btn-tinta">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset password
                        </button>
                    </div>
                </form>
        </section>

        <section class="kartu zona-bahaya mb-4" aria-labelledby="judul-hapus">
                <h2 id="judul-hapus" class="h4 text-danger mb-1">Hapus akun</h2>
                <p class="small text-muted mb-3">
                    Menghapus akun beserta {{ $mahasiswa->projects_count }} karya portofolio, semua foto, dan seluruh pengajuan topiknya.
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
                      onsubmit="return confirmSubmit(this, { title: 'Hapus akun mahasiswa?', message: {{ Js::from($pesanHapus) }}, confirmText: 'Ya, hapus akun', icon: 'bi-person-x' })">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash3 me-1"></i> Hapus akun ini
                    </button>
                </form>
        </section>
    </div>
</div>

@push('scripts')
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
@endpush
@endsection
