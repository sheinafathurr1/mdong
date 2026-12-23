@extends('mahasiswa.layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
@php $emailSementara = \App\Support\ImportMahasiswa::pakaiEmailSementara($user->email); @endphp

<header class="page-header">
    <span class="eyebrow mb-2">Akun</span>
    <h1>Pengaturan Akun</h1>
    <p>Perbarui kontak, email, foto profil, dan password-mu. Data akademik dikelola Admin Prodi.</p>
</header>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="status">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <aside class="panel-tinta panel-tinta-bintang p-4 text-center h-100">
            <div class="mb-3 d-flex justify-content-center">
                @if($user->visual_path)
                    <img src="{{ asset('storage/' . $user->visual_path) }}" alt="Foto profil" class="rounded-circle object-fit-cover" width="112" height="112" style="border: 3px solid var(--ink-3);">
                @else
                    <div class="rounded-circle d-grid font-display" style="width: 112px; height: 112px; place-items: center; background: var(--pink-soft); color: var(--pink-ink); font-size: 2.6rem;" aria-hidden="true">
                        {{ mb_substr($user->nama, 0, 1) }}
                    </div>
                @endif
            </div>

            <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                @method('PUT')
                <label for="photo" class="btn btn-light btn-sm mb-0" style="cursor: pointer;">
                    <i class="bi bi-camera me-1"></i> Ganti foto
                </label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="visually-hidden" onchange="this.form.submit()">
                @error('photo') <div class="small mt-2" style="color: var(--pink-glow);">{{ $message }}</div> @enderror
            </form>

            <h2 class="h4 mb-1">{{ $user->nama }}</h2>
            <p class="text-muted tabular mb-4">NIM {{ $user->nim }}</p>

            <dl class="text-start small mb-4 p-3 rounded-3" style="background: var(--ink-2);">
                <dt class="stat-label" style="color: var(--ink-muted);">Program studi</dt>
                <dd class="mb-2">{{ $user->program_studi }}</dd>
                <dt class="stat-label" style="color: var(--ink-muted);">Kelas</dt>
                <dd class="mb-2">{{ $user->kelas ?? '-' }}</dd>
                <dt class="stat-label" style="color: var(--ink-muted);">Angkatan</dt>
                <dd class="mb-0">{{ $user->angkatan }}</dd>
            </dl>
            <p class="small text-muted mb-0 text-start">
                <i class="bi bi-info-circle me-1"></i> Nama, NIM, kelas, angkatan, dan username hanya bisa diubah Admin Prodi. Hubungi admin jika ada yang keliru.
            </p>
        </aside>
    </div>

    <div class="col-lg-8">
        <section class="kartu mb-4" aria-labelledby="judul-kontak">
            <h2 id="judul-kontak" class="h4 mb-1">Kontak &amp; email</h2>
            <p class="text-muted small mb-4">Email dipakai untuk “Lupa password”. Nomor WhatsApp membantu pembimbing menghubungimu.</p>

            @if($emailSementara)
                <div class="alert alert-warning small mb-4" role="status">
                    <strong>Email akunmu masih sementara.</strong> Akun dibuat oleh Admin Prodi tanpa email aktif — isi email kampus atau pribadi supaya kamu bisa mereset password sendiri.
                </div>
            @endif

            <form action="{{ route('mahasiswa.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                               value="{{ old('email', $emailSementara ? '' : $user->email) }}"
                               placeholder="nama@student.telkomuniversity.ac.id" autocomplete="email" inputmode="email" maxlength="255" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" value="{{ $user->username }}" readonly>
                        <div class="form-text">Masuk tetap bisa memakai NIM.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="no_tlp" class="form-label">Nomor WhatsApp</label>
                        <input type="tel" class="form-control @error('no_tlp') is-invalid @enderror" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $user->no_tlp) }}" placeholder="Contoh: 081234567890" inputmode="tel" autocomplete="tel" maxlength="20">
                        @error('no_tlp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="url_sosmed" class="form-label">Media sosial / LinkedIn <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="url" class="form-control @error('url_sosmed') is-invalid @enderror" id="url_sosmed" name="url_sosmed" value="{{ old('url_sosmed', $user->url_sosmed) }}" placeholder="https://…">
                        @error('url_sosmed') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-aksi">Simpan perubahan</button>
                </div>
            </form>
        </section>

        <section class="kartu" id="ganti-password" aria-labelledby="judul-password">
            <h2 id="judul-password" class="h4 mb-1">Ganti password</h2>
            <p class="text-muted small mb-4">Minimal 8 karakter. Baru menerima password awal atau hasil reset dari Admin Prodi? Ganti di sini.</p>

            @if(session('perlu_ganti_password'))
                <div class="alert alert-warning small mb-4" role="status">
                    <i class="bi bi-key me-1"></i> Kamu masih memakai password awal. Ganti sekarang.
                </div>
            @endif

            <form action="{{ route('mahasiswa.profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="password_lama" class="form-label">Password lama</label>
                        <input type="password" class="form-control @error('password_lama') is-invalid @enderror" id="password_lama" name="password_lama" autocomplete="current-password" required>
                        @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="password" class="form-label">Password baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="password_confirmation" class="form-label">Ulangi password baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-tinta"><i class="bi bi-key me-1"></i> Ganti password</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
