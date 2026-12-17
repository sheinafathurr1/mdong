<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Portal Dosen') - Pra-TA Kriya</title>
    
    @include('partials.pwa-head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @include('partials.app-shell-styles')
</head>
<body>

    <div class="d-flex">
        <nav id="sidebar" class="d-flex flex-column shadow-sm" aria-label="Menu samping">
            <div class="sidebar-brand">
                <a href="{{ route('dosen.dashboard') }}" class="d-flex align-items-center text-decoration-none text-reset">
                    <div class="brand-icon" style="background-color: #1e293b;"><i class="bi bi-person-workspace"></i></div>
                    <span>Portal Dosen</span>
                </a>
                <button type="button" class="sidebar-close" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
            </div>
            
            <div class="p-3 overflow-y-auto">
                <div class="small text-muted fw-bold text-uppercase tracking-wide mb-2 px-3" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</div>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('dosen.dashboard') }}" class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-fill"></i> Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item mt-3">
                        <div class="small text-muted fw-bold text-uppercase tracking-wide mb-2 px-3" style="font-size: 0.7rem; letter-spacing: 1px;">Dosen Pembimbing</div>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dosen.topik.index') }}" class="nav-link {{ request()->routeIs('dosen.topik.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark-fill"></i> Topik Interest Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dosen.review.index') }}" class="nav-link {{ request()->routeIs('dosen.review.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i> Review Pengajuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dosen.bimbingan.index') }}" class="nav-link {{ request()->routeIs('dosen.bimbingan.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i> Bimbingan
                        </a>
                    </li>
                    
                    {{-- 
                        CATATAN PENTING: Sesuaikan 'is_admin' di bawah ini dengan nama kolom 
                        di tabel database 'dosens' Anda yang menandakan dia adalah Admin Prodi.
                        Contoh lain: $user->role === 'admin' atau $user->is_admin_prodi 
                    --}}
                    @if(Auth::guard('dosen')->user()->is_admin === 'YES')
                        <li class="nav-item mt-4">
                            <div class="small text-muted fw-bold text-uppercase tracking-wide mb-2 px-3" style="font-size: 0.7rem; letter-spacing: 1px;">
                                <i class="bi bi-shield-lock-fill text-warning me-1"></i> Modul Admin Prodi
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dosen.prodi.periode.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.periode.*') ? 'active' : '' }}">
                                <i class="bi bi-calendar-range-fill"></i> Setting Periode
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dosen.prodi.peserta.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.peserta.*') ? 'active' : '' }}">
                                <i class="bi bi-diagram-3-fill"></i> Kelola Peserta
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dosen.prodi.mahasiswa.index') }}" class="nav-link {{ request()->routeIs('dosen.prodi.mahasiswa.*') ? 'active' : '' }}">
                                <i class="bi bi-person-vcard-fill"></i> Akun Mahasiswa
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            
        </nav>

        <div id="content-wrapper" class="w-100">
            
            <nav class="navbar navbar-expand-lg navbar-glass py-3 px-4">
                <div class="container-fluid p-0 d-flex justify-content-between align-items-center flex-nowrap gap-2">

                    <button class="btn btn-light d-md-none border shadow-sm rounded-3 flex-shrink-0" type="button" id="sidebarToggle" aria-controls="sidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div class="topbar-title flex-grow-1">
                        <h5 class="fw-bold mb-0 text-dark text-truncate">@yield('title')</h5>
                    </div>

                    <div class="dropdown ms-auto flex-shrink-0">
                        @php $user = Auth::guard('dosen')->user(); @endphp
                        <button class="btn user-profile-btn dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if($user->visual_path)
                                <img src="{{ asset('storage/' . $user->visual_path) }}" alt="Avatar" class="user-avatar object-fit-cover">
                            @else
                                <div class="user-avatar" style="background-color: #1e293b;">{{ substr($user->nama, 0, 1) }}</div>
                            @endif
                            <span class="d-none d-sm-inline">{{ $user->nama }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2" style="min-width: 220px;">
                            <li class="px-3 py-2">
                                <span class="d-block fw-bold text-dark text-truncate">{{ $user->nama }}</span>
                                <span class="d-block small text-muted">NIP: {{ $user->nip ?? '-' }}</span>
                                <span class="d-block small text-muted">Kode: {{ $user->kode ?? '-' }}</span>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li><a class="dropdown-item rounded-3 py-2 fw-medium text-secondary" href="{{ route('dosen.profile.index') }}"><i class="bi bi-person-gear me-2"></i> Pengaturan Profil</a></li>
                            <li hidden data-pwa-install><button type="button" class="dropdown-item rounded-3 py-2 fw-medium text-secondary"><i class="bi bi-phone me-2"></i> Pasang Aplikasi</button></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-3 py-2 fw-bold text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                </div>
            </nav>

            <main class="main-content">
                @yield('content')
            </main>
            
            <footer class="app-footer mt-auto py-4 px-4 border-top bg-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-muted fw-medium">
                    <div>&copy; {{ date('Y') }} CoE CAATIS Telkom University. All rights reserved.</div>
                    <div class="mt-2 mt-md-0">Pra-Tugas Akhir S1 Kriya</div>
                </div>
            </footer>
        </div>
    </div>

    @include('partials.app-shell-mobile', ['bottomNav' => [
        ['route' => 'dosen.dashboard', 'active' => 'dosen.dashboard', 'icon' => 'bi-house', 'label' => 'Beranda'],
        ['route' => 'dosen.topik.index', 'active' => 'dosen.topik.*', 'icon' => 'bi-journal-bookmark', 'label' => 'Topik'],
        ['route' => 'dosen.review.index', 'active' => 'dosen.review.*', 'icon' => 'bi-inbox', 'label' => 'Review'],
        ['route' => 'dosen.bimbingan.index', 'active' => 'dosen.bimbingan.*', 'icon' => 'bi-people', 'label' => 'Bimbingan'],
    ]])

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    @include('partials.confirm-modal')
    @include('partials.pwa-script')

    @stack('scripts')
</body>
</html>