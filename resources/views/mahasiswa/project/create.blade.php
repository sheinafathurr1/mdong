@extends('mahasiswa.layouts.app')

@section('title', 'Tambah Karya')

@push('styles')
<style>
    .lembar-karya { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.5rem; margin: 0 0 1.25rem; }
    .lembar-judul { width: 100%; display: flex; align-items: center; gap: 0.75rem; font-size: 1rem; font-weight: 750; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px dashed var(--border-strong); }
    .lembar-nomor { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; background: var(--ink); color: #fffcf6; font-family: var(--font-display); font-size: 1.05rem; font-weight: 400; }
    .aksi-lembar { position: sticky; bottom: 0; z-index: 5; background: var(--paper); padding: 1rem 0; border-top: 1px solid var(--border); }
    @media (max-width: 767.98px) {
        .lembar-karya { padding: 1.1rem; }
        .aksi-lembar { bottom: calc(var(--bottom-nav-height) + env(safe-area-inset-bottom)); }
    }
</style>
@endpush

@section('content')
<a href="{{ route('mahasiswa.project.index') }}" class="btn-kembali"><i class="bi bi-arrow-left"></i> Batal, kembali ke portofolio</a>

<header class="page-header">
    <span class="eyebrow mb-2">Portofolio</span>
    <h1>Ceritakan karya terbaikmu</h1>
    <p>Bisa menambah beberapa karya sekaligus. Isian inilah yang dibaca dosen saat menilai pengajuanmu.</p>
</header>

@if($errors->any())
    <div class="alert alert-danger mb-4" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon me-2"></i>Ada isian yang perlu diperbaiki:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('mahasiswa.project.store') }}" method="POST" id="portfolioForm" enctype="multipart/form-data">
    @csrf

    <div id="dynamic-fields-container">
        @include('mahasiswa.project._lembar', ['i' => 0, 'nomor' => 1, 'bisaHapus' => false])
    </div>

    <div class="aksi-lembar d-flex flex-column flex-sm-row justify-content-between gap-2">
        <button type="button" id="add-project-btn" class="btn btn-light">
            <i class="bi bi-plus-lg me-1"></i> Tambah lembar karya
        </button>
        <button type="submit" class="btn btn-aksi btn-lg">Simpan portofolio</button>
    </div>
</form>

<template id="template-lembar">
    @include('mahasiswa.project._lembar', ['i' => '__I__', 'nomor' => 2, 'bisaHapus' => true])
</template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var projectIndex = 1;
        var container = document.getElementById('dynamic-fields-container');
        var template = document.getElementById('template-lembar').innerHTML;

        function nomoriUlang() {
            container.querySelectorAll('[data-nomor]').forEach(function (el, idx) { el.textContent = idx + 1; });
        }

        document.getElementById('add-project-btn').addEventListener('click', function () {
            var wrap = document.createElement('div');
            wrap.innerHTML = template.split('__I__').join(String(projectIndex));
            var lembar = wrap.firstElementChild;
            container.appendChild(lembar);
            projectIndex++;
            nomoriUlang();
            lembar.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
            var pertama = lembar.querySelector('input[type=text]');
            if (pertama) pertama.focus({ preventScroll: true });
        });

        window.removeProject = function (id) {
            var item = document.getElementById('project-item-' + id);
            if (item) { item.remove(); nomoriUlang(); }
        };

        // Batasi jumlah foto per karya langsung saat dipilih
        document.getElementById('portfolioForm').addEventListener('change', function (event) {
            var input = event.target;
            if (input.type !== 'file' || !input.dataset.maxFiles) return;
            var msg = input.parentNode.querySelector('.invalid-feedback');
            if (input.files.length > Number(input.dataset.maxFiles)) {
                input.value = '';
                input.classList.add('is-invalid');
                if (!msg) { msg = document.createElement('div'); msg.className = 'invalid-feedback'; input.after(msg); }
                msg.textContent = 'Maksimal ' + input.dataset.maxFiles + ' foto per karya. Pilih ulang.';
            } else {
                input.classList.remove('is-invalid');
            }
        });
    });
</script>
@endpush
