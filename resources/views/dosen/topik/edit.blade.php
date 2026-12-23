@extends('dosen.layouts.app')

@section('title', 'Edit Topik Interest')

@section('content')
<a href="{{ route('dosen.topik.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Batal, kembali ke topik</a>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <header class="page-header">
            <span class="eyebrow mb-2">Periode {{ $topik->periode->nama_kode ?? '-' }}</span>
            <h1>Edit topik interest</h1>
            <p>Perbarui rincian atau sesuaikan kuota bimbingan.</p>
        </header>

        <form action="{{ route('dosen.topik.update', $topik->topik_id) }}" method="POST" enctype="multipart/form-data" class="kartu p-4 p-lg-5">
            @csrf
            @method('PUT')
            @include('dosen.topik._form', ['topik' => $topik])
            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('dosen.topik.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-aksi px-4">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @include('partials.rich-editor')
@endpush
