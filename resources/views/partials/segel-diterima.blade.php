{{--
    Segel lilin "DITERIMA" untuk panel topik saat pengajuan disetujui.
    Dicap (animasi) hanya pada kunjungan pertama per pengajuan — kunci disimpan di localStorage.
    Dekoratif: status sudah diumumkan oleh chip "Diterima & final".
    Pakai: @include('partials.segel-diterima', ['kunci' => 'segel-diterima-' . $aplikasi->getKey()])
--}}
<span class="segel-diterima" data-segel="{{ $kunci ?? 'segel-diterima' }}" aria-hidden="true">
    <svg viewBox="0 0 120 120" width="120" height="120" fill="none" stroke="currentColor">
        <defs>
            <path id="segel-lingkar" d="M60 60m-45 0a45 45 0 1 1 90 0a45 45 0 1 1-90 0"/>
        </defs>
        <circle cx="60" cy="60" r="56" stroke-width="2.4"/>
        <circle cx="60" cy="60" r="35" stroke-width="1.2" opacity=".8"/>
        <text fill="currentColor" stroke="none" font-size="9.6" font-weight="750" letter-spacing="1.6">
            <textPath href="#segel-lingkar" textLength="276" lengthAdjust="spacing">PRA-TUGAS AKHIR ✦ SIHIR KRIYA ✦</textPath>
        </text>
        <path d="M60 36Q61.3 44.7 70 46Q61.3 47.3 60 56Q58.7 47.3 50 46Q58.7 44.7 60 36Z" fill="currentColor" stroke="none"/>
        <text class="segel-diterima-kata" x="60" y="72" text-anchor="middle" fill="currentColor" stroke="none" font-size="13.5" textLength="56" lengthAdjust="spacingAndGlyphs">DITERIMA</text>
    </svg>
</span>
@once
    @push('scripts')
    <script>
        // Cap segel sekali saja per pengajuan; kunjungan berikutnya tampil diam.
        document.querySelectorAll('[data-segel]').forEach(function (el) {
            var kunci = el.getAttribute('data-segel');
            try {
                if (!localStorage.getItem(kunci)) {
                    el.classList.add('dicap');
                    localStorage.setItem(kunci, '1');
                }
            } catch (e) { /* mode privat: tampil diam */ }
        });
    </script>
    @endpush
@endonce
