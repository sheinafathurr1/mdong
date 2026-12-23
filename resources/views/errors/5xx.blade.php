@extends('errors.sihir')
@section('kode', (string) (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500))
@section('judul', 'Server sedang bermasalah')
@section('pesan')
    Terjadi kesalahan di server. Coba muat ulang beberapa saat lagi. Jika terus terjadi, beri tahu Admin Prodi Kriya.
@endsection
@section('aksi')
    <button type="button" class="err-btn err-btn-utama" onclick="location.reload()">Muat ulang</button>
    <a href="{{ url('/') }}" class="err-btn err-btn-garis">Kembali ke beranda</a>
@endsection
