@extends('errors.sihir')
@section('kode', '503')
@section('judul', 'Buku mantra sedang dirapikan')
@section('pesan')
    Portal sedang dalam pemeliharaan singkat. Data dan portofoliomu aman. Silakan buka lagi beberapa menit lagi.
@endsection
@section('aksi')
    <button type="button" class="err-btn err-btn-utama" onclick="location.reload()">Coba lagi</button>
@endsection
