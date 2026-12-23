@extends('errors.sihir')
@section('kode', (string) (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 400))
@section('judul', 'Permintaan tidak bisa diproses')
@section('pesan')
    Ada yang tidak cocok dengan permintaan ini. Kembali ke halaman sebelumnya dan coba lagi.
@endsection
