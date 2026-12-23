{{--
    Emblem kartu peran di halaman masuk (konsep "Rasi Mantra"):
    - mahasiswa: bintang pertama dengan jejak menuju bintang kecil (mulai merapal mantra riset)
    - dosen: rasi tiga bintang yang saling terhubung (pembimbing)
    Warna: currentColor untuk garis/bintang kecil, --aksen untuk bintang utama.
    Pemakaian: @include('partials.emblem-peran', ['peran' => 'mahasiswa'])
--}}
<svg class="emblem-peran" viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @if (($peran ?? 'mahasiswa') === 'dosen')
        <path d="M14 33L25 14L37 30Z" stroke-width="1.3" opacity="0.55"/>
        <path d="M25 6.5Q26.27 12.72 32.5 14Q26.27 15.28 25 21.5Q23.73 15.28 17.5 14Q23.73 12.72 25 6.5Z" fill="var(--aksen, currentColor)"/>
        <path d="M14 27Q15.02 31.98 20 33Q15.02 34.02 14 39Q12.98 34.02 8 33Q12.98 31.98 14 27Z" fill="currentColor"/>
        <path d="M37 25Q37.85 29.15 42 30Q37.85 30.85 37 35Q36.15 30.85 32 30Q36.15 29.15 37 25Z" fill="currentColor"/>
    @else
        <path d="M27 19.5Q31.5 17 33 14.5" stroke-width="1.6" stroke-dasharray="0.1 3.4"/>
        <path d="M19 16Q21.04 25.96 31 28Q21.04 30.04 19 40Q16.96 30.04 7 28Q16.96 25.96 19 16Z" fill="var(--aksen, currentColor)"/>
        <path d="M36 7.3Q36.71 10.79 40.2 11.5Q36.71 12.21 36 15.7Q35.29 12.21 31.8 11.5Q35.29 10.79 36 7.3Z" fill="currentColor"/>
    @endif
</svg>
