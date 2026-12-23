@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <a href="{{ route('login') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke halaman masuk</a>
    <span class="eyebrow mb-2">Pulihkan akses</span>
    <h1>Lupa Password?</h1>
    <p class="lead-kecil">Masukkan email yang tersimpan di akunmu. Kami kirimkan tautan untuk membuat password baru.</p>

    @if (session('status'))
        <div class="alert alert-success mb-4" role="status">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            @foreach ($errors->all() as $error)
                <div><i class="bi bi-exclamation-octagon me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <fieldset class="mb-4">
            <legend class="form-label">Saya masuk sebagai</legend>
            <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="role" id="role_mahasiswa" value="mahasiswa" {{ $role === 'mahasiswa' ? 'checked' : '' }}>
                <label class="btn btn-outline-dark py-2" for="role_mahasiswa">Mahasiswa</label>

                <input type="radio" class="btn-check" name="role" id="role_dosen" value="dosen" {{ $role === 'dosen' ? 'checked' : '' }}>
                <label class="btn btn-outline-dark py-2" for="role_dosen">Dosen &amp; Prodi</label>
            </div>
        </fieldset>

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@student.telkomuniversity.ac.id" autocomplete="email" inputmode="email" required autofocus>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-aksi btn-lg">Kirim Tautan Reset</button>
        </div>
    </form>

    <div class="segel mt-4">
        <span class="segel-lilin" aria-hidden="true"><span class="sparkle"></span></span>
        <div>
            <strong>Belum pernah mengisi email?</strong>
            <p>Akun mahasiswa yang dibuat Admin Prodi belum punya email aktif. Minta Admin Prodi Kriya untuk mereset password-mu, lalu isi email di Pengaturan Akun.</p>
        </div>
    </div>
@endsection
