@extends('layouts.auth')

@section('title', 'Masuk')

@push('styles')
<style>
    .role-btn {
        width: 100%;
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 1.1rem;
        text-align: left;
        padding: 1.15rem 1.25rem;
        border-radius: var(--r-lg);
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text);
        transition: border-color 0.15s ease, transform 0.15s ease, background-color 0.15s ease;
    }
    .role-btn:hover { border-color: var(--ink); }
    .role-btn:hover .role-panah { transform: translateX(4px); color: var(--ink); }
    /* Tile melengkung seperti pintu ("pilih pintu masukmu"), isinya emblem rasi bintang. */
    .role-tanda {
        width: 56px; height: 64px;
        border-radius: 28px 28px 12px 12px;
        display: grid; place-items: center;
    }
    .role-tanda .emblem-peran { display: block; transition: transform 0.18s ease-out; }
    .role-btn.mahasiswa .role-tanda { background: var(--pink-soft); color: var(--pink-ink); --aksen: var(--pink); }
    .role-btn.dosen .role-tanda { background: var(--ink); color: #fffcf6; --aksen: var(--pink-glow); }
    .role-btn:hover .emblem-peran, .role-btn:focus-visible .emblem-peran { transform: translateY(-2px) scale(1.04); }
    .role-judul { font-family: var(--font-display); font-size: 1.35rem; line-height: 1.2; display: block; }
    .role-ket { font-size: 0.86rem; color: var(--muted); display: block; margin-top: 0.15rem; }
    .role-panah { color: var(--muted); font-size: 1.15rem; transition: transform 0.15s ease, color 0.15s ease; }
    .form-masuk[hidden], #role-selection[hidden] { display: none !important; }
    .petunjuk-nim {
        display: flex; gap: 0.6rem; align-items: flex-start;
        font-size: 0.82rem; color: var(--muted); margin-top: 0.5rem;
    }
    .petunjuk-nim .sparkle { color: var(--pink); margin-top: 0.2rem; }
    @media (max-width: 991.98px) {
        .role-tanda { width: 50px; height: 58px; border-radius: 25px 25px 11px 11px; }
        .role-tanda .emblem-peran { width: 36px; height: 36px; }
        .role-judul { font-size: 1.2rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .role-tanda .emblem-peran { transition: none; }
        .role-btn:hover .emblem-peran, .role-btn:focus-visible .emblem-peran { transform: none; }
    }
</style>
@endpush

@section('content')
    @php
        $peranLama = old('role_type');
        $pesanGagal = $errors->first('login_error') ?: ($errors->any() ? $errors->first() : null);
    @endphp

    @if (session('status'))
        <div class="alert alert-success mb-4" role="status">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    @if ($pesanGagal)
        <div class="alert alert-danger mb-4" role="alert">
            <i class="bi bi-exclamation-octagon me-2"></i>{{ $pesanGagal }}
        </div>
    @endif

    <section id="role-selection" @if($peranLama) hidden @endif>
        <span class="eyebrow mb-2">SIHIR KRIYA</span>
        <h1>Selamat Datang</h1>
        <p class="lead-kecil">Pilih pintu masukmu ke buku mantra riset Kriya.</p>

        <div class="d-grid gap-3">
            <button type="button" class="role-btn mahasiswa" onclick="showForm('mahasiswa')">
                <span class="role-tanda" aria-hidden="true">@include('partials.emblem-peran', ['peran' => 'mahasiswa'])</span>
                <span>
                    <span class="role-judul">Mahasiswa</span>
                    <span class="role-ket">Masuk dengan NIM — portofolio, topik, dan status pengajuan.</span>
                </span>
                <i class="bi bi-arrow-right role-panah" aria-hidden="true"></i>
            </button>

            <button type="button" class="role-btn dosen" onclick="showForm('dosen')">
                <span class="role-tanda" aria-hidden="true">@include('partials.emblem-peran', ['peran' => 'dosen'])</span>
                <span>
                    <span class="role-judul">Dosen &amp; Prodi</span>
                    <span class="role-ket">Review pengajuan, kelola topik, dan atur periode.</span>
                </span>
                <i class="bi bi-arrow-right role-panah" aria-hidden="true"></i>
            </button>
        </div>

        @if(config('prata.registrasi_mahasiswa'))
            <p class="text-muted small mt-4 mb-0">
                NIM-mu belum terdaftar? <a href="{{ route('register') }}" class="fw-bold">Daftar akun mahasiswa</a>
            </p>
        @endif

        <div class="auth-kaki">
            <p class="mb-0"><i class="bi bi-info-circle me-1"></i> Kendala masuk? Hubungi Admin Prodi Kriya.</p>
            <div class="mt-3" hidden data-pwa-install>
                <button type="button" class="btn btn-light btn-sm"><i class="bi bi-phone me-1"></i> Pasang aplikasi di HP</button>
            </div>
        </div>
    </section>

    <section id="form-mahasiswa" class="form-masuk" @if($peranLama !== 'mahasiswa') hidden @endif>
        <button type="button" class="btn-kembali" onclick="showRoles()">
            <i class="bi bi-arrow-left"></i> Pilih peran lain
        </button>
        <span class="eyebrow mb-2">Mahasiswa</span>
        <h1>Masuk dengan NIM</h1>
        <p class="lead-kecil">Akun mahasiswa sudah disiapkan Admin Prodi berdasarkan daftar peserta Pra-TA.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="role_type" value="mahasiswa">

            <div class="mb-3">
                <label for="username_mhs" class="form-label">NIM</label>
                <input type="text" class="form-control form-control-lg tabular" id="username_mhs" name="username"
                       value="{{ $peranLama === 'mahasiswa' ? old('username') : '' }}"
                       placeholder="Contoh: 1060524000xx" inputmode="numeric" autocomplete="username" autocapitalize="none" spellcheck="false" required>
            </div>

            <div class="mb-2">
                <label for="password_mhs" class="form-label">Password</label>
                <div class="password-wrap">
                    <input type="password" class="form-control form-control-lg password-field" id="password_mhs" name="password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
                </div>
            </div>

            <div class="petunjuk-nim">
                <span class="sparkle" aria-hidden="true"></span>
                <span>Baru pertama masuk? Pakai password awal dari Admin Prodi, lalu segera ganti di <strong>Pengaturan Akun</strong>.</span>
            </div>

            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('password.request', ['role' => 'mahasiswa']) }}" class="small fw-semibold text-muted py-2">Lupa password?</a>
            </div>

            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-aksi btn-lg">Masuk ke Portal Mahasiswa</button>
            </div>
        </form>

        @if(config('prata.registrasi_mahasiswa'))
            <p class="text-muted small mt-4 mb-0">
                NIM-mu belum terdaftar? <a href="{{ route('register') }}" class="fw-bold">Daftar akun mahasiswa</a>
            </p>
        @endif
    </section>

    <section id="form-dosen" class="form-masuk" @if($peranLama !== 'dosen') hidden @endif>
        <button type="button" class="btn-kembali" onclick="showRoles()">
            <i class="bi bi-arrow-left"></i> Pilih peran lain
        </button>
        <span class="eyebrow mb-2">Dosen &amp; Prodi</span>
        <h1>Ruang Dosen</h1>
        <p class="lead-kecil">Masuk dengan username akun dosen dari Prodi.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="role_type" value="dosen">

            <div class="mb-3">
                <label for="username_dosen" class="form-label">Username</label>
                <input type="text" class="form-control form-control-lg" id="username_dosen" name="username"
                       value="{{ $peranLama === 'dosen' ? old('username') : '' }}"
                       autocomplete="username" autocapitalize="none" spellcheck="false" required>
            </div>

            <div class="mb-2">
                <label for="password_dosen" class="form-label">Password</label>
                <div class="password-wrap">
                    <input type="password" class="form-control form-control-lg password-field" id="password_dosen" name="password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('password.request', ['role' => 'dosen']) }}" class="small fw-semibold text-muted py-2">Lupa password?</a>
            </div>

            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-tinta btn-lg">Masuk Ruang Dosen</button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    var roleSelection = document.getElementById('role-selection');
    var formMahasiswa = document.getElementById('form-mahasiswa');
    var formDosen = document.getElementById('form-dosen');

    function showForm(role) {
        roleSelection.hidden = true;
        formMahasiswa.hidden = role !== 'mahasiswa';
        formDosen.hidden = role !== 'dosen';
        var input = document.getElementById(role === 'mahasiswa' ? 'username_mhs' : 'username_dosen');
        if (input) input.focus();
    }

    function showRoles() {
        formMahasiswa.hidden = true;
        formDosen.hidden = true;
        roleSelection.hidden = false;
        var pertama = roleSelection.querySelector('.role-btn');
        if (pertama) pertama.focus();
    }

    // Setelah gagal masuk, langsung fokus ke password agar NIM/username tidak perlu diketik ulang.
    @if($peranLama)
        (function () {
            var pw = document.getElementById(@json($peranLama === 'mahasiswa' ? 'password_mhs' : 'password_dosen'));
            if (pw) pw.focus();
        })();
    @endif
</script>
@endpush
