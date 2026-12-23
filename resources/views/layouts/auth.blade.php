{{--
    Layout halaman masuk/daftar/reset SIHIR KRIYA.
    Kiri: "sampul" tinta dengan logo SIHIR KRIYA, logo KTF & CAATIS, dan tagline portal.
    Kanan: halaman kertas berisi formulir (@section('content')).
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Masuk') · SIHIR KRIYA</title>

    @include('partials.pwa-head')
    @include('partials.aset-tema')
    <style>
        body { background: var(--ink); }
        .auth {
            display: grid;
            grid-template-columns: minmax(380px, 46%) 1fr;
            min-height: 100vh;
            min-height: 100dvh;
        }
        .auth-sampul {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 2.25rem 3rem 2.5rem;
            background-color: var(--ink);
            background-image: var(--tenun);
            color: #fffcf6;
        }
        .auth-mitra { display: flex; justify-content: flex-end; align-items: center; gap: 1.25rem; }
        .auth-mitra img { height: 30px; width: auto; }
        .auth-logo { margin: auto 0; padding: 2.5rem 0; }
        .auth-logo img { width: min(330px, 70%); height: auto; display: block; }
        .auth-tagline { font-family: var(--font-display); font-size: clamp(1.6rem, 1.1rem + 1.3vw, 2.35rem); line-height: 1.18; max-width: 15ch; margin: 0 0 0.9rem; }
        .auth-tagline em { font-style: normal; color: var(--pink-glow); }
        .auth-sub { color: var(--ink-text); font-size: 0.9rem; max-width: 42ch; margin: 0; }
        .auth-bintang { position: absolute; background: var(--lav); -webkit-mask: var(--sparkle) center / contain no-repeat; mask: var(--sparkle) center / contain no-repeat; pointer-events: none; }
        .auth-bintang.b1 { width: 22px; height: 22px; top: 31%; right: 16%; opacity: 0.7; }
        .auth-bintang.b2 { width: 12px; height: 12px; top: 26%; right: 23%; opacity: 0.5; }
        .auth-bintang.b3 { width: 220px; height: 220px; bottom: -60px; right: -50px; opacity: 0.09; }

        .auth-halaman {
            background: var(--paper);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem clamp(1.5rem, 5vw, 5rem);
            border-radius: 22px 0 0 22px;
        }
        .auth-isi { width: 100%; max-width: 460px; margin: 0 auto; }
        .auth-isi.lebar { max-width: 620px; }
        .auth-isi h1 { font-size: clamp(2rem, 1.6rem + 1.2vw, 2.6rem); margin-bottom: 0.35rem; }
        .auth-isi .lead-kecil { color: var(--muted); margin-bottom: 2rem; }
        .auth-kaki { margin-top: 2.25rem; padding-top: 1.25rem; border-top: 1px solid var(--border); font-size: 0.82rem; color: var(--muted); }

        .password-wrap { position: relative; }
        .password-wrap .form-control { padding-right: 3.25rem; }
        .toggle-password {
            position: absolute; top: 50%; right: 4px; transform: translateY(-50%);
            width: 44px; height: 44px; border: 0; background: transparent; color: var(--muted);
            border-radius: 8px; display: grid; place-items: center;
        }
        .toggle-password:hover { color: var(--text); }

        @media (max-width: 991.98px) {
            .auth { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .auth-sampul { padding: calc(1.1rem + env(safe-area-inset-top)) 1.25rem 2.75rem; }
            .auth-mitra img { height: 22px; }
            .auth-logo { margin: 0; padding: 1.25rem 0 1rem; display: flex; align-items: center; gap: 1.1rem; }
            .auth-logo img { width: 92px; flex-shrink: 0; }
            .auth-tagline { font-size: 1.35rem; max-width: 18ch; margin: 0; }
            .auth-sub { display: none; }
            .auth-bintang.b1, .auth-bintang.b2 { display: none; }
            .auth-bintang.b3 { width: 140px; height: 140px; bottom: -40px; right: -30px; }
            .auth-halaman {
                justify-content: flex-start;
                border-radius: 20px 20px 0 0;
                margin-top: -1.5rem;
                position: relative;
                padding: 1.75rem max(1.15rem, env(safe-area-inset-right)) calc(2rem + env(safe-area-inset-bottom)) max(1.15rem, env(safe-area-inset-left));
            }
            .auth-isi h1 { font-size: 1.9rem; }
            .auth-isi .lead-kecil { margin-bottom: 1.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="auth">
        <aside class="auth-sampul" aria-label="SIHIR KRIYA">
            <div class="auth-mitra">
                <img src="{{ asset('brand/ktf-terang.png') }}" alt="Kriya Tekstil &amp; Fashion" width="121" height="30">
                <img src="{{ asset('brand/caatis.png') }}" alt="CAATIS" width="152" height="30">
            </div>

            <div class="auth-logo">
                <img src="{{ asset('brand/sihir-kriya-putih.webp') }}" alt="SIHIR KRIYA — Sistem Informasi Himpunan Ide Riset" width="552" height="560">
                <div class="d-lg-none">
                    <p class="auth-tagline">Mantra Awal Menuju Riset <em>Karya Terbaikmu.</em></p>
                </div>
            </div>

            <div class="d-none d-lg-block">
                <p class="auth-tagline">Mantra Awal Menuju Riset <em>Karya Terbaikmu.</em></p>
                <p class="auth-sub">Kumpulkan portofolio, pilih topik Pra-Tugas Akhir, dan temukan dosen pembimbing — Program Studi Kriya Tekstil &amp; Fashion, Telkom University.</p>
            </div>

            <span class="auth-bintang b1 kerlip" aria-hidden="true"></span>
            <span class="auth-bintang b2 kerlip-2" aria-hidden="true"></span>
            <span class="auth-bintang b3" aria-hidden="true"></span>
        </aside>

        <main class="auth-halaman">
            <div class="auth-isi @yield('lebar')">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = this.parentElement.querySelector('input');
                var icon = this.querySelector('i');
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                icon.classList.toggle('bi-eye', tampil);
                icon.classList.toggle('bi-eye-slash', !tampil);
                this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>
    @stack('scripts')
    @include('partials.pwa-script')
    @include('partials.rasa-halus')
</body>
</html>
