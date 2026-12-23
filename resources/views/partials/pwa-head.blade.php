{{-- Meta PWA: manifest, ikon, warna tema, dan dukungan "Add to Home Screen" iOS. --}}
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#15131a">
<meta name="application-name" content="SIHIR KRIYA">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="SIHIR KRIYA">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="format-detection" content="telephone=no">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<meta name="description" content="SIHIR KRIYA — Sistem Informasi Himpunan Ide Riset Kriya Tekstil &amp; Fashion, Telkom University: portofolio, pemilihan topik, dan penetapan dosen pembimbing Pra-Tugas Akhir.">

{{-- Pratinjau tautan (WhatsApp, Telegram, LINE, X): kartu tinta 1200x630 bertagline portal. --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="SIHIR KRIYA">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="SIHIR KRIYA · Portal Pra-Tugas Akhir Kriya Tekstil &amp; Fashion">
<meta property="og:description" content="Mantra Awal Menuju Riset Karya Terbaikmu. Portofolio, pemilihan topik, dan penetapan dosen pembimbing Pra-TA.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('brand/og-sihir-kriya.jpg') }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="SIHIR KRIYA: Mantra Awal Menuju Riset Karya Terbaikmu.">
<meta name="twitter:card" content="summary_large_image">
