<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Akun Mahasiswa - Pra-TA Kriya</title>

    @include('partials.pwa-head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 620px;
            padding: 3rem 3.5rem;
            margin: 2rem;
        }
        .brand-logo {
            width: 44px; height: 44px; background: #0f172a; color: #ffffff; border-radius: 13px;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;
        }
        .form-label { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b; margin-bottom: 0.4rem; }
        .form-control, .form-select {
            border: 2px solid #f1f5f9; border-radius: 14px; background-color: #f8fafc; font-weight: 500;
            padding: 0.75rem 1rem; transition: border-color 0.2s, background-color 0.2s;
        }
        .form-control:focus, .form-select:focus { border-color: #0f172a; background-color: #ffffff; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #dc3545; background-color: #fff; }
        .form-text { font-size: 0.78rem; color: #94a3b8; }
        .text-uppercase::placeholder { text-transform: none; }
        .section-title { font-size: 0.72rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #94a3b8; margin: 1.75rem 0 1rem; display: flex; align-items: center; gap: 0.75rem; }
        .section-title::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
        .password-wrap { position: relative; }
        .password-wrap .form-control { padding-right: 3rem; }
        .password-wrap .form-control.is-invalid { background-image: none; }
        .toggle-password { position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); border: 0; background: none; color: #94a3b8; padding: 0.35rem 0.5rem; }
        .toggle-password:hover { color: #0f172a; }
        .prodi-chip { display: inline-flex; align-items: center; gap: 0.4rem; background: #f1f5f9; border-radius: 999px; padding: 0.4rem 0.9rem; font-weight: 700; font-size: 0.8rem; }
        .form-check-input { width: 1.15em; height: 1.15em; margin-top: 0.2em; }
        .form-check-input:checked { background-color: #0f172a; border-color: #0f172a; }
        .btn-submit { padding: 1rem; border-radius: 14px; font-weight: 700; letter-spacing: 0.5px; }
        .btn-back { font-weight: 700; color: #64748b; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 1.75rem; }
        .btn-back:hover { color: #0f172a; }
        /* Honeypot anti-bot: disembunyikan dari pengguna */
        .hp-field { position: absolute !important; left: -10000px !important; width: 1px; height: 1px; overflow: hidden; }

        @media (max-width: 575.98px) {
            body { align-items: flex-start; }
            .auth-card {
                padding: 1.75rem 1.25rem; border-radius: 20px;
                margin: max(1rem, env(safe-area-inset-top)) 1rem max(1rem, env(safe-area-inset-bottom));
            }
            .section-title { margin-top: 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <a href="{{ route('login') }}" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Login</a>

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
            <div>
                <h3 class="fw-black text-dark mb-0">Daftar Akun Mahasiswa</h3>
                <p class="text-muted fw-medium small mb-0">Pra-TA Kriya &middot; Telkom University</p>
            </div>
        </div>

        @if (! $dibuka)
            <div class="alert alert-warning bg-warning-subtle border-0 rounded-4 p-4 mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-lock-fill me-2"></i>Pendaftaran sedang ditutup</div>
                <div class="small">Pendaftaran akun mahasiswa belum dibuka atau sudah ditutup. Silakan hubungi Admin Prodi Kriya untuk dibuatkan akun.</div>
            </div>
            <a href="{{ route('login') }}" class="btn btn-dark btn-submit w-100">Kembali ke Login</a>
        @else
            <p class="text-muted small mb-0">
                Isi data sesuai data akademik Anda. Setelah akun dibuat, Anda langsung masuk dan bisa melengkapi portofolio karya.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger bg-danger-subtle border-0 rounded-3 text-danger mt-4 mb-0" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Periksa kembali isian Anda:</div>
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
                    <span class="prodi-chip"><i class="bi bi-palette-fill"></i> {{ $programStudi }}</span>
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
                        <div class="form-text">4&ndash;30 karakter: huruf, angka, - atau _, tanpa spasi. Paling mudah diingat: pakai NIM.</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="password-wrap">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                                   placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" maxlength="72" required>
                            <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash-fill"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label">Ulangi Password <span class="text-danger">*</span></label>
                        <div class="password-wrap">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password_confirmation" name="password_confirmation"
                                   placeholder="Ketik ulang password" autocomplete="new-password" maxlength="72" required>
                            <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash-fill"></i></button>
                        </div>
                    </div>
                    @error('password') <div class="col-12 mt-1"><div class="small text-danger">{{ $message }}</div></div> @enderror
                </div>

                <div class="form-check mt-4 mb-4">
                    <input class="form-check-input @error('pernyataan') is-invalid @enderror" type="checkbox" value="1" id="pernyataan" name="pernyataan" {{ old('pernyataan') ? 'checked' : '' }} required>
                    <label class="form-check-label small fw-medium text-dark" for="pernyataan">
                        Saya menyatakan data di atas benar dan milik saya sendiri. Nama, NIM, kelas, dan angkatan tidak dapat diubah sendiri setelah akun dibuat.
                    </label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-dark btn-submit shadow-sm" id="btn-daftar">
                        Buat Akun <i class="bi bi-person-plus-fill ms-2"></i>
                    </button>
                </div>
            </form>

            <p class="text-center text-muted small fw-medium mt-4 mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-dark">Masuk di sini</a>
            </p>
        @endif
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = this.parentElement.querySelector('input');
                var icon = this.querySelector('i');
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                icon.classList.toggle('bi-eye-fill', tampil);
                icon.classList.toggle('bi-eye-slash-fill', !tampil);
                this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });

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

    @include('partials.pwa-script')
</body>
</html>
