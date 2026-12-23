{{--
    Aset tampilan bersama (layout aplikasi & halaman masuk):
    Bootstrap + ikon dari CDN, font lokal (Bricolage Grotesque + Onest), dan tema SIHIR KRIYA di public/css/sihir.css.
--}}
@php $versiTema = @filemtime(public_path('css/sihir.css')) ?: '1'; @endphp
<link rel="preload" href="{{ asset('fonts/onest-var.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/bricolage-sihir.woff2') }}" as="font" type="font/woff2" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('css/sihir.css') }}?v={{ $versiTema }}">
{{-- Perpindahan halaman yang memudar (View Transitions); dimatikan bila pengguna meminta gerak minimal. --}}
<style>@media (prefers-reduced-motion: no-preference) { @view-transition { navigation: auto; } }</style>
