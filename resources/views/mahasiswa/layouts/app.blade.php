@extends('layouts.shell')

@php $user = Auth::guard('mahasiswa')->user(); @endphp

@section('portal', 'Portal Mahasiswa')
@section('profil-url', route('mahasiswa.profile.index'))
@section('beranda-url', route('mahasiswa.dashboard'))
@section('peran', 'Mahasiswa')

@section('nav')
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}" @if(request()->routeIs('mahasiswa.dashboard')) aria-current="page" @endif>
                <i class="bi bi-house-door"></i> Beranda
            </a>
        </li>
    </ul>

    <div class="sidebar-label">Persiapan</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('mahasiswa.project.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.project.*') ? 'active' : '' }}" @if(request()->routeIs('mahasiswa.project.*')) aria-current="page" @endif>
                <i class="bi bi-collection"></i> Portofolio Karya
            </a>
        </li>
    </ul>

    <div class="sidebar-label">Pendaftaran</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('mahasiswa.topik.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.topik.*') ? 'active' : '' }}" @if(request()->routeIs('mahasiswa.topik.*')) aria-current="page" @endif>
                <i class="bi bi-compass"></i> Eksplorasi Topik
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.application.status') }}" class="nav-link {{ request()->routeIs('mahasiswa.application.*') ? 'active' : '' }}" @if(request()->routeIs('mahasiswa.application.*')) aria-current="page" @endif>
                <i class="bi bi-hourglass-split"></i> Status Pengajuan
            </a>
        </li>
    </ul>

    <div class="sidebar-label">Akun</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('mahasiswa.profile.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.profile.*') ? 'active' : '' }}" @if(request()->routeIs('mahasiswa.profile.*')) aria-current="page" @endif>
                <i class="bi bi-person-gear"></i> Pengaturan Akun
            </a>
        </li>
    </ul>
@endsection

@section('menu-pengguna')
    <button class="btn user-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $user->nama }}">
        @if($user->visual_path)
            <img src="{{ asset('storage/' . $user->visual_path) }}" alt="" class="user-avatar">
        @else
            <span class="user-avatar" aria-hidden="true">{{ mb_substr($user->nama, 0, 1) }}</span>
        @endif
        <span class="d-none d-sm-inline">{{ explode(' ', $user->nama)[0] }}</span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end mt-2 p-2" style="min-width: 240px;">
        <li class="px-3 py-2">
            <span class="d-block fw-bold">{{ $user->nama }}</span>
            <span class="d-block small text-muted tabular">NIM {{ $user->nim }}</span>
        </li>
        <li><hr class="dropdown-divider my-2"></li>
        <li><a class="dropdown-item rounded-2 py-2" href="{{ route('mahasiswa.profile.index') }}"><i class="bi bi-person-gear me-2"></i> Pengaturan Akun</a></li>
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
        ['route' => 'mahasiswa.dashboard', 'active' => 'mahasiswa.dashboard', 'icon' => 'bi-house-door', 'label' => 'Beranda'],
        ['route' => 'mahasiswa.project.index', 'active' => 'mahasiswa.project.*', 'icon' => 'bi-collection', 'label' => 'Portofolio'],
        ['route' => 'mahasiswa.topik.index', 'active' => 'mahasiswa.topik.*', 'icon' => 'bi-compass', 'label' => 'Topik'],
        ['route' => 'mahasiswa.application.status', 'active' => 'mahasiswa.application.*', 'icon' => 'bi-hourglass-split', 'label' => 'Status'],
    ]])
@endsection
