@extends('errors.sihir')
@section('kode', '500')
@section('judul', 'Mantranya gagal dirapal')
@section('pesan')
    Terjadi kesalahan di server, bukan karena isianmu. Coba muat ulang beberapa saat lagi. Jika terus terjadi, beri tahu Admin Prodi Kriya beserta jam kejadiannya.
@endsection
@section('aksi')
    <button type="button" class="err-btn err-btn-utama" onclick="location.reload()">Muat ulang</button>
    <a href="{{ url('/') }}" class="err-btn err-btn-garis">Kembali ke beranda</a>
@endsection
