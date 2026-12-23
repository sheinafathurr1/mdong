{{--
    Layout halaman error SIHIR KRIYA ("halaman yang hilang dari buku mantra").
    Sengaja mandiri: tidak memakai session, auth, maupun Bootstrap CDN, supaya tetap
    tampil walau error terjadi sebelum aplikasi selesai dimuat.

    Section: kode, judul, pesan, aksi (opsional), ilustrasi (opsional).
--}}
@php
    $kode = trim($__env->yieldContent('kode'));
    $berangka = preg_replace('/0/', '<span class="nol" aria-hidden="true"></span>', e($kode));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>@yield('judul') · SIHIR KRIYA</title>
    <meta name="theme-color" content="#15131a">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
    <link rel="stylesheet" href="{{ asset('css/sihir.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-rows: auto 1fr auto;
            background-color: var(--ink);
            background-image: var(--tenun);
            color: #fffcf6;
            font-family: var(--font-sans);
        }
        a { color: inherit; }
        .err-atas, .err-bawah {
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: max(1.25rem, env(safe-area-inset-top)) clamp(1.25rem, 4vw, 3rem) 1.25rem;
        }
        .err-atas img.sihir { height: 52px; width: auto; }
        .err-mitra { display: flex; align-items: center; gap: 1rem; }
        .err-mitra img { height: 22px; width: auto; opacity: 0.9; }
        .err-bawah { padding-top: 1rem; padding-bottom: max(1.25rem, env(safe-area-inset-bottom)); color: var(--ink-muted); font-size: 0.82rem; }
        .err-isi {
            width: min(1080px, 100%);
            margin: 0 auto;
            padding: 1rem clamp(1.25rem, 4vw, 3rem) 2rem;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
            align-items: center;
            gap: clamp(1.5rem, 5vw, 4rem);
        }
        .err-kode {
            font-family: var(--font-display);
            font-size: clamp(5.5rem, 3rem + 11vw, 11rem);
            line-height: 0.9;
            letter-spacing: -0.02em;
            color: #fffcf6;
            display: flex; align-items: center;
            margin: 0 0 1.25rem;
        }
        .err-kode .nol {
            display: inline-block;
            width: 0.62em; height: 0.78em;
            margin: 0 0.04em;
            background: var(--pink-glow);
            -webkit-mask: var(--sparkle) center / contain no-repeat;
            mask: var(--sparkle) center / contain no-repeat;
        }
        .err-eyebrow { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--pink-glow); font-size: 0.75rem; font-weight: 750; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 0.75rem; }
        .err-eyebrow .sparkle { width: 0.85em; height: 0.85em; }
        .err-judul { font-family: var(--font-display); font-weight: 400; font-size: clamp(1.7rem, 1.2rem + 1.6vw, 2.5rem); line-height: 1.12; letter-spacing: -0.012em; margin: 0 0 0.75rem; text-wrap: balance; }
        .err-pesan { color: var(--ink-text); line-height: 1.65; max-width: 46ch; margin: 0 0 1.75rem; text-wrap: pretty; }
        .err-pesan strong { color: #fffcf6; }
        .err-aksi { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .err-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            min-height: 48px; padding: 0 1.35rem; border-radius: var(--r-md);
            font: 700 0.95rem/1 var(--font-sans); text-decoration: none; cursor: pointer;
            border: 1px solid transparent; transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .err-btn-utama { background: var(--green); color: #fffcf6; }
        .err-btn-utama:hover { background: var(--green-ink); }
        .err-btn-garis { background: transparent; color: #fffcf6; border-color: rgba(255, 252, 246, 0.28); }
        .err-btn-garis:hover { border-color: #fffcf6; }
        .err-btn:focus-visible { outline: 2px solid var(--mint); outline-offset: 3px; }
        .err-rasi { justify-self: end; width: min(100%, 360px); color: var(--ink-muted); }
        .err-rasi svg { display: block; width: 100%; height: auto; }
        @media (max-width: 767.98px) {
            .err-isi { grid-template-columns: 1fr; padding-top: 0.5rem; }
            .err-rasi { order: -1; justify-self: start; width: 190px; }
            .err-atas img.sihir { height: 40px; }
            .err-mitra img { height: 18px; }
            .err-bawah { flex-direction: column; align-items: flex-start; gap: 0.25rem; }
            .err-aksi .err-btn { flex: 1 1 100%; }
        }
    </style>
</head>
<body>
    <header class="err-atas">
        <a href="{{ url('/') }}" aria-label="SIHIR KRIYA, ke beranda">
            <img class="sihir" src="{{ asset('brand/sihir-kriya-putih.webp') }}" alt="SIHIR KRIYA" width="552" height="560">
        </a>
        <div class="err-mitra">
            <img src="{{ asset('brand/ktf-terang.png') }}" alt="Kriya Tekstil &amp; Fashion" width="560" height="139">
            <img src="{{ asset('brand/caatis.png') }}" alt="CAATIS" width="480" height="95">
        </div>
    </header>

    <main class="err-isi">
        <div>
            <span class="err-eyebrow"><span class="sparkle" aria-hidden="true"></span> Error {{ $kode }}</span>
            <p class="err-kode" aria-hidden="true">{!! $berangka !!}</p>
            <h1 class="err-judul">@yield('judul')</h1>
            <p class="err-pesan">@yield('pesan')</p>
            <div class="err-aksi">
                @hasSection('aksi')
                    @yield('aksi')
                @else
                    <a href="{{ url('/') }}" class="err-btn err-btn-utama">Kembali ke beranda</a>
                    <button type="button" class="err-btn err-btn-garis" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')">Halaman sebelumnya</button>
                @endif
            </div>
        </div>
        <div class="err-rasi" aria-hidden="true">
            {{-- Rasi bintang dengan satu bintang yang "hilang" (garis putus-putus) --}}
            <svg viewBox="0 0 320 240" fill="none" stroke="currentColor" stroke-linecap="round">
                <path d="M46 168 L118 70 L204 118 L276 52" stroke-width="1.4" opacity="0.7"/>
                <path d="M204 118 L238 196" stroke-width="1.4" stroke-dasharray="2 7" opacity="0.7"/>
                <path d="M46 150Q49 165 64 168Q49 171 46 186Q43 171 28 168Q43 165 46 150Z" fill="currentColor" stroke="none"/>
                <path d="M118 44Q123 65 144 70Q123 75 118 96Q113 75 92 70Q113 65 118 44Z" fill="var(--pink-glow)" stroke="none"/>
                <path d="M204 100Q207 115 222 118Q207 121 204 136Q201 121 186 118Q201 115 204 100Z" fill="currentColor" stroke="none"/>
                <path d="M276 38Q278.5 49.5 290 52Q278.5 54.5 276 66Q273.5 54.5 262 52Q273.5 49.5 276 38Z" fill="currentColor" stroke="none"/>
                <path d="M238 174Q242 192 260 196Q242 200 238 218Q234 200 216 196Q234 192 238 174Z" stroke-width="1.6" stroke-dasharray="3 4"/>
            </svg>
        </div>
    </main>

    <footer class="err-bawah">
        <span>Mantra Awal Menuju Riset Karya Terbaikmu.</span>
        <span>Kendala berulang? Hubungi Admin Prodi Kriya.</span>
    </footer>
</body>
</html>
