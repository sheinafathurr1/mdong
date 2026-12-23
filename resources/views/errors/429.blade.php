@extends('errors.sihir')
@php
    $tunggu = isset($exception) && method_exists($exception, 'getHeaders') ? (int) ($exception->getHeaders()['Retry-After'] ?? 0) : 0;
@endphp
@section('kode', '429')
@section('judul', 'Terlalu banyak percobaan')
@section('pesan')
    Demi keamanan akun, percobaan dibatasi sementara.
    @if($tunggu > 0)
        Coba lagi dalam <strong>{{ $tunggu >= 60 ? ceil($tunggu / 60) . ' menit' : $tunggu . ' detik' }}</strong>.
    @else
        Tunggu sebentar, lalu coba lagi.
    @endif
@endsection
