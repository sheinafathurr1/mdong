@extends('errors.sihir')
@section('kode', '419')
@section('judul', 'Sesimu sudah kedaluwarsa')
@section('pesan')
    Halaman terlalu lama dibiarkan terbuka, jadi formulirnya tidak bisa dikirim demi keamanan. Kembali, <strong>muat ulang halaman</strong>, lalu coba kirim lagi.
@endsection
@section('aksi')
    <a href="{{ route('login') }}" class="err-btn err-btn-utama">Ke halaman masuk</a>
    <button type="button" class="err-btn err-btn-garis" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')">Kembali &amp; muat ulang</button>
@endsection
