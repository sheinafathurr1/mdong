@extends('layouts.auth')

@section('title', 'Daftar Akun Mahasiswa')
@section('lebar', 'lebar')

@push('styles')
<style>
    .section-title {
        display: flex; align-items: center; gap: 0.5rem;
        font-size: 0.72rem; font-weight: 750; letter-spacing: 0.09em; text-transform: uppercase;
        color: var(--muted); margin: 2rem 0 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border);
    }
    .section-title::before { content: ""; width: 0.7rem; height: 0.7rem; background: var(--pink); -webkit-mask: var(--sparkle) center / contain no-repeat; mask: var(--sparkle) center / contain no-repeat; }
    /* Honeypot anti-bot: disembunyikan dari pengguna */
    .hp-field { position: absolute !important; left: -10000px !important; width: 1px; height: 1px; overflow: hidden; }
</style>
@endpush

@section('content')
    <a href="{{ route('login') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke halaman masuk</a>
    <span class="eyebrow mb-2">Mahasiswa baru di SIHIR KRIYA</span>
    <h1>Daftar Akun Mahasiswa</h1>

    @if (! $dibuka)
        <div class="alert alert-warning p-4 mb-4" role="status">
            <div class="fw-bold mb-1"><i class="bi bi-lock me-2"></i>Pendaftaran sedang ditutup</div>
            <div class="small">Pendaftaran akun mahasiswa belum dibuka atau sudah ditutup. Silakan hubungi Admin Prodi Kriya untuk dibuatkan akun.</div>
        </div>
        <a href="{{ route('login') }}" class="btn btn-tinta btn-lg w-100">Kembali ke halaman masuk</a>
    @else
        <p class="lead-kecil mb-0">
            Isi sesuai data akademik. Setelah akun dibuat, kamu langsung masuk dan bisa mulai menyusun portofolio karya.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger mt-4 mb-0" role="alert">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon me-2"></i>Periksa kembali isian Anda:</div>
                <ul class="mb-0 ps-4 small fw-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" novalidate id="form-register">
            @csrf

            <div class="hp-field" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="section-title">Data Akademik</div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}"
                       placeholder="Sesuai data kampus" autocomplete="name" maxlength="100" required autofocus>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-7">
                    <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim') }}"
                           placeholder="Contoh: 1605221001" inputmode="numeric" pattern="[0-9]*" maxlength="15" required>
                    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-5">
                    <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                    <select class="form-select @error('angkatan') is-invalid @enderror" id="angkatan" name="angkatan" required>
                        <option value="" disabled {{ old('angkatan') ? '' : 'selected' }}>Pilih tahun</option>
                        @foreach ($daftarAngkatan as $tahun)
                            <option value="{{ $tahun }}" {{ (string) old('angkatan') === (string) $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endforeach
                    </select>
                    @error('angkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-uppercase @error('kelas') is-invalid @enderror" id="kelas" name="kelas" value="{{ old('kelas') }}"
                           placeholder="Contoh: KR-46-01" maxlength="20" autocapitalize="characters" required>
                    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6">
                    <label for="no_tlp" class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control @error('no_tlp') is-invalid @enderror" id="no_tlp" name="no_tlp" value="{{ old('no_tlp') }}"
                           placeholder="Contoh: 081234567890" inputmode="tel" autocomplete="tel" maxlength="20" required>
                    @error('no_tlp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="form-label mb-0">Program Studi</span>
                <span class="chip chip-pink"><span class="sparkle"></span> {{ $programStudi }}</span>
            </div>

            <div class="section-title">Akun Login</div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@student.telkomuniversity.ac.id" autocomplete="email" inputmode="email" maxlength="255" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @else
                    <div class="form-text">Gunakan email aktif &mdash; dipakai untuk reset password jika lupa.</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}"
                       placeholder="Contoh: NIM Anda" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="30" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @else
                    <div class="form-text">4&ndash;30 karakter: huruf, angka, - atau _, tanpa spasi. Halaman masuk tetap bisa memakai NIM.</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="password-wrap">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                               placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" maxlength="72" required>
                        <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label">Ulangi Password <span class="text-danger">*</span></label>
                    <div class="password-wrap">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password_confirmation" name="password_confirmation"
                               placeholder="Ketik ulang password" autocomplete="new-password" maxlength="72" required>
                        <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
                    </div>
                </div>
                @error('password') <div class="col-12 mt-1"><div class="small text-danger">{{ $message }}</div></div> @enderror
            </div>

            <div class="form-check mt-4 mb-4">
                <input class="form-check-input @error('pernyataan') is-invalid @enderror" type="checkbox" value="1" id="pernyataan" name="pernyataan" {{ old('pernyataan') ? 'checked' : '' }} required>
                <label class="form-check-label small" for="pernyataan">
                    Saya menyatakan data di atas benar dan milik saya sendiri. Nama, NIM, kelas, dan angkatan tidak dapat diubah sendiri setelah akun dibuat.
                </label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-aksi btn-lg" id="btn-daftar">Buat Akun</button>
            </div>
        </form>

        <p class="text-muted small mt-4 mb-0">
            Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk di sini</a>
        </p>
    @endif
@endsection

@push('scripts')
<script>
    // Cegah klik ganda yang membuat request dobel
    var form = document.getElementById('form-register');
    if (form) {
        form.addEventListener('submit', function () {
            var btn = document.getElementById('btn-daftar');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Membuat akun...';
        });
    }
</script>
@endpush
