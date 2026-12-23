@extends('layouts.shell')

@php
    $user = Auth::guard('dosen')->user();
    $adminProdi = $user->is_admin === 'YES';
@endphp

@section('portal', $adminProdi ? 'Portal Dosen · Admin Prodi' : 'Portal Dosen')
@section('profil-url', route('dosen.profile.index'))
@section('beranda-url', route('dosen.dashboard'))
@section('peran', $adminProdi ? 'Dosen · Admin Prodi' : 'Dosen')
@section('bantuan', 'Masalah akun atau periode? Hubungi Admin Prodi Kriya.')

@section('nav')
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('dosen.dashboard') }}" class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}" @if(request()->routeIs('dosen.dashboard')) aria-current="page" @endif>
                <i class="bi bi-house-door"></i> Beranda
            </a>
        </li>
    </ul>

    <div class="sidebar-label">Dosen Pembimbing</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('dosen.topik.index') }}" class="nav-link {{ request()->routeIs('dosen.topik.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.topik.*')) aria-current="page" @endif>
                <i class="bi bi-journal-bookmark"></i> Topik Interest Saya
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dosen.review.index') }}" class="nav-link {{ request()->routeIs('dosen.review.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.review.*')) aria-current="page" @endif>
                <i class="bi bi-inbox"></i> Review Pengajuan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dosen.bimbingan.index') }}" class="nav-link {{ request()->routeIs('dosen.bimbingan.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.bimbingan.*')) aria-current="page" @endif>
                <i class="bi bi-people"></i> Bimbingan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dosen.profile.index') }}" class="nav-link {{ request()->routeIs('dosen.profile.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.profile.*')) aria-current="page" @endif>
                <i class="bi bi-person-gear"></i> Pengaturan Profil
            </a>
        </li>
    </ul>

    @if($adminProdi)
        <div class="sidebar-label admin"><i class="bi bi-shield-lock"></i> Admin Prodi</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dosen.prodi.periode.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.periode.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.prodi.periode.*')) aria-current="page" @endif>
                    <i class="bi bi-calendar-range"></i> Setting Periode
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dosen.prodi.peserta.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.peserta.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.prodi.peserta.*')) aria-current="page" @endif>
                    <i class="bi bi-diagram-3"></i> Kelola Peserta
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.mahasiswa.*') ? 'active' : '' }}" @if(request()->routeIs('dosen.prodi.mahasiswa.*')) aria-current="page" @endif>
                    <i class="bi bi-person-vcard"></i> Akun Mahasiswa
                </a>
            </li>
        </ul>
    @endif
@endsection

@section('menu-pengguna')
    <button class="btn user-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $user->nama }}">
        @if($user->visual_path)
            <img src="{{ asset('storage/' . $user->visual_path) }}" alt="" class="user-avatar">
        @else
            <span class="user-avatar" aria-hidden="true">{{ mb_substr($user->nama, 0, 1) }}</span>
        @endif
        <span class="d-none d-sm-inline text-truncate" style="max-width: 220px;">{{ $user->nama }}</span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end mt-2 p-2" style="min-width: 240px;">
        <li class="px-3 py-2">
            <span class="d-block fw-bold text-truncate">{{ $user->nama }}</span>
            <span class="d-block small text-muted tabular">NIP {{ $user->nip ?? '-' }} · Kode {{ $user->kode ?? '-' }}</span>
        </li>
        <li><hr class="dropdown-divider my-2"></li>
        <li><a class="dropdown-item rounded-2 py-2" href="{{ route('dosen.profile.index') }}"><i class="bi bi-person-gear me-2"></i> Pengaturan Profil</a></li>
        <li hidden data-pwa-install><button type="button" class="dropdown-item rounded-2 py-2"><i class="bi bi-phone me-2"></i> Pasang Aplikasi</button></li>
        <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                @csrf
                <button type="submit" class="dropdown-item rounded-2 py-2 fw-semibold text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
            </form>
        </li>
    </ul>
@endsection

@section('navigasi-bawah')
    @include('partials.app-shell-mobile', ['bottomNav' => [
        ['route' => 'dosen.dashboard', 'active' => 'dosen.dashboard', 'icon' => 'bi-house-door', 'label' => 'Beranda'],
        ['route' => 'dosen.topik.index', 'active' => 'dosen.topik.*', 'icon' => 'bi-journal-bookmark', 'label' => 'Topik'],
        ['route' => 'dosen.review.index', 'active' => 'dosen.review.*', 'icon' => 'bi-inbox', 'label' => 'Review'],
        ['route' => 'dosen.bimbingan.index', 'active' => 'dosen.bimbingan.*', 'icon' => 'bi-people', 'label' => 'Bimbingan'],
    ]])
@endsection
