@extends('dosen.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Profil Saya</h3>
</div>

@if(session('success'))
    <div class="alert alert-dark bg-dark text-white border-0 alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border border-light-subtle shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="mb-4">
                    @if($user->visual_path)
                        <img src="{{ asset('storage/' . $user->visual_path) }}" alt="Foto Profil" class="rounded-circle object-fit-cover shadow-sm" width="120" height="120">
                    @else
                        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 120px; height: 120px; font-size: 2.5rem; font-weight: bold;">
                            {{ substr($user->nama, 0, 1) }}
                        </div>
                    @endif
                </div>

                <form action="{{ route('dosen.profile.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                    @csrf
                    @method('PUT')
                    <label for="photo" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-medium mb-0" style="cursor: pointer;">
                        <i class="bi bi-camera me-1"></i> Ganti Foto
                    </label>
                    <input type="file" id="photo" name="photo" accept="image/*" class="d-none" onchange="this.form.submit()">
                    @error('photo') <div class="small text-danger mt-2">{{ $message }}</div> @enderror
                </form>

                <h4 class="fw-bold mb-1">{{ $user->nama }}</h4>
                <p class="text-muted mb-3">{{ $user->kode }}</p>

                <div class="bg-light rounded-3 p-3 text-start mb-3 border">
                    <div class="mb-2">
                        <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 0.7rem;">Program Studi</small>
                        <span class="fw-medium text-dark">{{ $user->program_studi }}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 0.7rem;">Username</small>
                        <span class="fw-medium text-dark">{{ $user->username }}</span>
                    </div>
                    <div>
                        <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 0.7rem;">Status</small>
                        <span class="fw-medium text-dark">{{ $user->is_admin === 'YES' ? 'Dosen & Admin Prodi' : 'Dosen Pembimbing' }}</span>
                    </div>
                </div>
                <div class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i> Program studi & username diatur oleh Admin Prodi.
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border border-light-subtle shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4">Data Diri, Kontak & Grup Bimbingan</h5>

                <form action="{{ route('dosen.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 mb-2">
                            <label for="nama" class="form-label fw-medium small">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" placeholder="Contoh: Dr. Rina Kusuma, M.Sn." required>
                            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="email" class="form-label fw-medium small">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            <div class="form-text small text-muted">Dipakai untuk link reset password.</div>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label for="kode" class="form-label fw-medium small">Kode Dosen <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase" id="kode" name="kode" value="{{ old('kode', $user->kode) }}" maxlength="10" required>
                            @error('kode') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-3 mb-2">
                            <label for="nip" class="form-label fw-medium small">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $user->nip) }}" maxlength="30">
                            @error('nip') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="no_tlp" class="form-label fw-medium small">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control" id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $user->no_tlp) }}" placeholder="Contoh: 08123456789">
                            @error('no_tlp') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="link_grup" class="form-label fw-medium small">Link Grup Bimbingan (WhatsApp / Telegram / dll)</label>
                            <input type="url" class="form-control" id="link_grup" name="link_grup" value="{{ old('link_grup', $user->link_grup) }}" placeholder="https://chat.whatsapp.com/... atau https://t.me/...">
                            @error('link_grup') <small class="text-danger">{{ $message }}</small> @enderror
                            <div class="form-text small text-muted mt-2">
                                <i class="bi bi-info-circle me-1"></i> Link ini akan ditampilkan ke mahasiswa yang aplikasinya sudah <strong>disetujui</strong>, supaya mereka bisa langsung bergabung ke grup bimbingan Anda.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-dark px-4 py-2 fw-medium rounded-3">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border border-light-subtle shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4"><i class="bi bi-shield-lock me-2"></i>Ganti Password</h5>

                <form action="{{ route('dosen.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="password_lama" class="form-label fw-medium small">Password Lama</label>
                            <input type="password" class="form-control" id="password_lama" name="password_lama" autocomplete="current-password" required>
                            @error('password_lama') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="password" class="form-label fw-medium small">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="password_confirmation" class="form-label fw-medium small">Ulangi Password Baru</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="form-text small text-muted mt-2">Minimal 8 karakter.</div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-3">
                        <button type="submit" class="btn btn-outline-dark px-4 py-2 fw-medium rounded-3">
                            <i class="bi bi-key me-2"></i> Ganti Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
