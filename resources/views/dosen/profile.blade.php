@extends('dosen.layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<header class="page-header">
    <span class="eyebrow mb-2">Akun</span>
    <h1>Pengaturan profil</h1>
    <p>Nama, kontak, dan link grup bimbingan. Mahasiswa tidak melihat namamu — link grup hanya muncul untuk mahasiswa yang sudah kamu terima.</p>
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
                    <span class="avatar-huruf" style="width: 112px; height: 112px; font-size: 2.6rem;" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}</span>
                @endif
            </div>

            <form action="{{ route('dosen.profile.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                @method('PUT')
                <label for="photo" class="btn btn-light btn-sm mb-0" style="cursor: pointer;">
                    <i class="bi bi-camera me-1"></i> Ganti foto
                </label>
                <input type="file" id="photo" name="photo" accept="image/*" class="visually-hidden" onchange="this.form.submit()">
                @error('photo') <div class="small mt-2" style="color: var(--pink-glow);">{{ $message }}</div> @enderror
            </form>

            <h2 class="h4 mb-1">{{ $user->nama }}</h2>
            <p class="text-muted mb-4">Kode {{ $user->kode }}</p>

            <dl class="text-start small mb-4 p-3 rounded-3" style="background: var(--ink-2);">
                <dt class="stat-label" style="color: var(--ink-muted);">Program studi</dt>
                <dd class="mb-2">{{ $user->program_studi }}</dd>
                <dt class="stat-label" style="color: var(--ink-muted);">Username</dt>
                <dd class="mb-2">{{ $user->username }}</dd>
                <dt class="stat-label" style="color: var(--ink-muted);">Peran</dt>
                <dd class="mb-0">{{ $user->is_admin === 'YES' ? 'Dosen & Admin Prodi' : 'Dosen pembimbing' }}</dd>
            </dl>
            <p class="small text-muted mb-0 text-start">
                <i class="bi bi-info-circle me-1"></i> Program studi dan username diatur oleh Admin Prodi.
            </p>
        </aside>
    </div>

    <div class="col-lg-8">
        <section class="kartu mb-4" aria-labelledby="judul-data">
            <h2 id="judul-data" class="h4 mb-1">Data diri, kontak &amp; grup bimbingan</h2>
            <p class="text-muted small mb-4">Email dipakai untuk “Lupa password”.</p>

            <form action="{{ route('dosen.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nama" class="form-label">Nama lengkap & gelar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" placeholder="Contoh: Dr. Rina Kusuma, M.Sn." required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="kode" class="form-label">Kode dosen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-uppercase @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $user->kode) }}" maxlength="10" required>
                        @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="nip" class="form-label">NIP</label>
                        <input type="text" class="form-control tabular @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $user->nip) }}" maxlength="30" inputmode="numeric">
                        @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="no_tlp" class="form-label">Nomor WhatsApp</label>
                        <input type="tel" class="form-control @error('no_tlp') is-invalid @enderror" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $user->no_tlp) }}" placeholder="Contoh: 08123456789" inputmode="tel" autocomplete="tel">
                        @error('no_tlp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="link_grup" class="form-label">Link grup bimbingan</label>
                        <input type="url" class="form-control @error('link_grup') is-invalid @enderror" id="link_grup" name="link_grup" value="{{ old('link_grup', $user->link_grup) }}" placeholder="https://chat.whatsapp.com/…">
                        @error('link_grup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">WhatsApp, Telegram, dll. Tampil untuk mahasiswa yang sudah <strong>diterima</strong>.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-aksi">Simpan perubahan</button>
                </div>
            </form>
        </section>

        <section class="kartu" id="ganti-password" aria-labelledby="judul-password">
            <h2 id="judul-password" class="h4 mb-1">Ganti Password</h2>
            <p class="text-muted small mb-4">Minimal 8 karakter. Akun baru memakai password awal — ganti dengan milikmu sendiri.</p>

            @if(session('perlu_ganti_password'))
                <div class="alert alert-warning small mb-4" role="status">
                    <i class="bi bi-key me-1"></i> Kamu masih memakai password awal. Ganti sekarang.
                </div>
            @endif

            <form action="{{ route('dosen.profile.password') }}" method="POST">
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
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" autocomplete="new-password" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="password_confirmation" class="form-label">Ulangi password baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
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
