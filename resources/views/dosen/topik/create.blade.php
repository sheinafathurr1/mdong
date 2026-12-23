@extends('dosen.layouts.app')

@section('title', 'Tulis Topik Interest')

@section('content')
<a href="{{ route('dosen.topik.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Kembali ke topik</a>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <header class="page-header">
            <span class="eyebrow mb-2">Periode {{ $periodeAktif->nama_kode }}</span>
            <h1>Tulis topik interest</h1>
            <p>Tentukan fokus penelitian dan kuota bimbingan. Mahasiswa membaca topik ini tanpa melihat namamu.</p>
        </header>

        <form action="{{ route('dosen.topik.store') }}" method="POST" enctype="multipart/form-data" class="kartu p-4 p-lg-5">
            @csrf
            <input type="hidden" name="periode_id" value="{{ $periodeAktif->periode_id }}">
            @include('dosen.topik._form', ['topik' => null])
            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('dosen.topik.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-aksi px-4">Publikasikan topik</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @include('partials.rich-editor')
@endpush
