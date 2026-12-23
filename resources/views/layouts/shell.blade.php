{{--
    Kerangka aplikasi SIHIR KRIYA (dipakai layout mahasiswa & dosen).
    Section yang diisi layout peran: portal, beranda-url, peran, nav, menu-pengguna, navigasi-bawah.
    Section dari halaman: title, content, dan @push('scripts').
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Beranda') · SIHIR KRIYA</title>

    @include('partials.pwa-head')
    @include('partials.aset-tema')
    @stack('styles')
</head>
<body>
    <a href="#konten-utama" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-tinta" style="z-index: 2000;">Lewati ke konten</a>

    <nav id="sidebar" aria-label="Menu samping">
        <div class="sidebar-brand">
            <a href="@yield('beranda-url')" aria-label="SIHIR KRIYA — beranda">
                <img src="{{ asset('brand/sihir-kriya-putih.webp') }}" alt="SIHIR KRIYA" width="91" height="92">
            </a>
            <button type="button" class="sidebar-close" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
        </div>
        <span class="sidebar-peran"><span class="sparkle"></span> @yield('peran')</span>

        <div class="sidebar-nav">
            @yield('nav')
        </div>

        <div class="sidebar-foot">
            <div class="logo-mitra">
                <img src="{{ asset('brand/ktf-terang.png') }}" alt="Kriya Tekstil &amp; Fashion" width="89" height="22">
                <img src="{{ asset('brand/caatis.png') }}" alt="CAATIS" width="111" height="22">
            </div>
            @yield('bantuan', 'Butuh bantuan? Hubungi Admin Prodi Kriya.')
        </div>
    </nav>

    <div id="content-wrapper">
        <header class="topbar">
            <button class="topbar-toggle" type="button" id="sidebarToggle" aria-controls="sidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-title">
                <div class="crumb">@yield('portal')</div>
                <h5>@yield('title')</h5>
            </div>

            <div class="dropdown flex-shrink-0">
                @yield('menu-pengguna')
            </div>
        </header>

        <main class="main-content" id="konten-utama" tabindex="-1">
            @if(session('perlu_ganti_password') && ! request()->routeIs('*.profile.*'))
                <div class="alert alert-warning d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4" role="status">
                    <div><i class="bi bi-key me-2"></i><strong>Kamu masih memakai password awal.</strong> Ganti sekarang supaya akunmu tidak dipakai orang lain.</div>
                    <a href="@yield('profil-url')#ganti-password" class="btn btn-warning btn-sm flex-shrink-0">Ganti password</a>
                </div>
            @endif
            @yield('content')
        </main>

        @include('partials.app-footer')
    </div>

    @yield('navigasi-bawah')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.confirm-modal')
    @include('partials.pwa-script')
    @include('partials.rasa-halus')
    @stack('scripts')
</body>
</html>
