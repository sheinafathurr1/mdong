@extends('layouts.auth')

@section('title', 'Buat Password Baru')

@section('content')
    <span class="eyebrow mb-2">Pulihkan akses</span>
    <h1>Buat Password Baru</h1>
    <p class="lead-kecil">Untuk akun {{ $role === 'dosen' ? 'Dosen & Prodi' : 'Mahasiswa' }}. Minimal 8 karakter.</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            @foreach ($errors->all() as $error)
                <div><i class="bi bi-exclamation-octagon me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password baru</label>
            <div class="password-wrap">
                <input type="password" class="form-control form-control-lg" id="password" name="password" autocomplete="new-password" required minlength="8">
                <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Ulangi password baru</label>
            <div class="password-wrap">
                <input type="password" class="form-control form-control-lg" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required minlength="8">
                <button type="button" class="toggle-password" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-aksi btn-lg">Simpan Password Baru</button>
        </div>
    </form>
@endsection
