@extends('mahasiswa.layouts.app')

@section('title', 'Status Pengajuan')

@section('content')
<header class="page-header">
    <span class="eyebrow mb-2">Status Pengajuan</span>
    <h1>Ke mana mantramu sampai?</h1>
    <p>Pantau proses review portofolio dan penetapan dosen pembimbing Pra-Tugas Akhir.</p>
</header>

@if(!$aplikasi)
    <div class="kosong-state">
        @include('partials.ilustrasi-kosong', ['varian' => 'rasi'])
        <h2 class="h4">Belum ada pengajuan</h2>
        <p>Kamu belum mengajukan diri ke topik mana pun. Lengkapi portofolio, lalu pilih satu topik interest dosen.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-aksi">Jelajahi topik</a>
            <a href="{{ route('mahasiswa.project.index') }}" class="btn btn-light">Cek portofolio</a>
        </div>
    </div>
@else
    @php
        $status = $aplikasi->status;
        $tgl = $aplikasi->tanggal_submit ? \Carbon\Carbon::parse($aplikasi->tanggal_submit)->locale('id')->translatedFormat('d F Y') : null;
        $langkah = [
            ['nama' => 'Diajukan', 'ket' => $tgl, 'state' => 'selesai'],
            ['nama' => 'Direview', 'ket' => $status === 'APPLIED' ? 'Menunggu review dosen' : 'Sudah ditinjau', 'state' => $status === 'APPLIED' ? 'aktif' : 'selesai'],
            match ($status) {
                'APPROVED' => ['nama' => 'Diterima', 'ket' => 'Siap bimbingan', 'state' => 'selesai'],
                'REJECTED' => ['nama' => 'Belum diterima', 'ket' => 'Coba topik lain', 'state' => 'gagal'],
                default => ['nama' => 'Diterima', 'ket' => 'Pembimbing ditetapkan', 'state' => 'menunggu'],
            },
        ];
        $linkGrup = $aplikasi->topik->dosen->link_grup ?? null;
    @endphp

    <section class="kartu mb-4" aria-labelledby="judul-tahap">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h2 id="judul-tahap" class="h4 mb-0">Tahapan pengajuan</h2>
            @if($status === 'APPROVED')
                <span class="chip chip-hijau"><i class="bi bi-check2-circle"></i> Diterima &amp; final</span>
            @elseif($status === 'APPLIED')
                <span class="chip chip-amber"><i class="bi bi-hourglass-split"></i> Menunggu review</span>
            @else
                <span class="chip chip-pink"><i class="bi bi-x-circle"></i> Belum diterima</span>
            @endif
        </div>

        @include('partials.mantra', ['langkah' => $langkah, 'label' => 'Tahapan pengajuan'])

        @if($status === 'REJECTED')
            <div class="alert alert-danger mt-4 mb-0 d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
                <div>
                    <strong class="d-block">Pengajuan ini belum diterima.</strong>
                    Dosen menilai portofolio belum sesuai kebutuhan topik ini. Kamu bisa langsung mengajukan diri ke topik lain.
                </div>
                <a href="{{ route('mahasiswa.topik.index') }}" class="btn btn-danger flex-shrink-0">Cari topik lain</a>
            </div>
        @endif
    </section>

    <div class="row g-4">
        <div class="col-md-6">
            <section class="panel-tinta panel-tinta-bintang p-4 p-lg-5 h-100 d-flex flex-column" aria-labelledby="judul-topik">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="min-w-0">
                        <span class="eyebrow mb-3">Topik pilihan</span>
                        <h2 id="judul-topik" class="h3 mb-4">{{ $aplikasi->topik->nama_topik }}</h2>
                    </div>
                    @if($status === 'APPROVED')
                        @include('partials.segel-diterima', ['kunci' => 'segel-diterima-' . $aplikasi->getKey()])
                    @endif
                </div>
                <div class="mt-auto pt-3 small text-muted" style="border-top: 1px solid var(--ink-line);">
                    <i class="bi bi-calendar-check me-2"></i>Diajukan {{ $tgl ?? '-' }}
                </div>
            </section>
        </div>

        <div class="col-md-6">
            <section class="kartu h-100 d-flex flex-column" aria-labelledby="judul-pembimbing">
                <div class="stat-label mb-3" id="judul-pembimbing">Dosen pembimbing</div>

                <div class="segel mb-4">
                    <span class="segel-lilin" aria-hidden="true"><span class="sparkle"></span></span>
                    <div>
                        <strong>Identitas dirahasiakan</strong>
                        <p>
                            @if($status === 'APPROVED')
                                Pembimbingmu sudah ditetapkan. Sesuai aturan blind matching, nama dosen tidak ditampilkan di portal — perkenalan dilakukan di grup bimbingan.
                            @else
                                Blind matching: kamu memilih topik dari isinya, tanpa melihat nama dosen. Identitas dosen tetap dirahasiakan di portal.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-auto">
                    @if($status === 'APPROVED')
                        @if($linkGrup)
                            <a href="{{ $linkGrup }}" target="_blank" rel="noopener noreferrer" class="btn btn-aksi btn-lg w-100">
                                <i class="bi bi-chat-dots me-2"></i>Gabung grup bimbingan
                            </a>
                        @else
                            <button class="btn btn-light w-100" disabled>
                                <i class="bi bi-hourglass-split me-2"></i>Link grup belum tersedia
                            </button>
                            <p class="form-text text-center mb-0 mt-2">Pembimbingmu belum menambahkan link grup. Cek lagi nanti.</p>
                        @endif
                    @else
                        <button class="btn btn-light w-100" disabled>
                            <i class="bi bi-lock me-2"></i>Grup terbuka setelah diterima
                        </button>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endif
@endsection
