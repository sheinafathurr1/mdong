{{--
    Ilustrasi keadaan kosong bergaya "rasi bintang" Buku Mantra Kriya.
    Pakai: @include('partials.ilustrasi-kosong', ['varian' => 'rasi'|'cari'|'karya'|'tulis'])
      rasi  — rasi yang belum terbentuk (antrean/daftar kosong)
      cari  — lensa di atas rasi (pencarian tanpa hasil)
      karya — bingkai kain kosong dengan benang (portofolio kosong)
      tulis — lembar catatan & pena yang menarik garis ke bintang (topik belum ditulis)
    Garis memakai currentColor; bintang utama memakai --pink. Dekoratif (aria-hidden).
--}}
@php
    $varian = $varian ?? 'rasi';
    // Bintang empat sudut berpusat di (x, y) dengan jari-jari r.
    $bintang = function (float $x, float $y, float $r): string {
        $k = $r * 0.16;
        $n = fn (float $v) => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
        return sprintf(
            'M%1$s %2$sQ%3$s %4$s %5$s %6$sQ%3$s %7$s %1$s %8$sQ%9$s %7$s %10$s %6$sQ%9$s %4$s %1$s %2$sZ',
            ...array_map($n, [$x, $y - $r, $x + $k, $y - $k, $x + $r, $y, $y + $k, $y + $r, $x - $k, $x - $r])
        );
    };
@endphp
<svg class="ilustrasi-kosong" viewBox="0 0 160 112" width="160" height="112" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($varian)
        @case('cari')
            <path d="M22 80L50 42L78 70" stroke-width="1.3" stroke-dasharray="2 5" opacity=".7"/>
            <path d="{{ $bintang(22, 80, 7) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(50, 42, 9) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(78, 70, 6) }}" stroke-width="1.4"/>
            <circle cx="104" cy="50" r="24" stroke-width="2"/>
            <path d="M121 67L140 86" stroke-width="5"/>
            <path d="{{ $bintang(104, 50, 9) }}" fill="var(--pink)" stroke="none"/>
            <path d="{{ $bintang(136, 22, 4) }}" fill="currentColor" stroke="none" opacity=".55"/>
            @break

        @case('karya')
            <rect x="34" y="18" width="84" height="70" rx="6" stroke-width="2"/>
            <rect x="44" y="28" width="64" height="50" rx="3" stroke-width="1.3" stroke-dasharray="3 4" opacity=".7"/>
            <path d="M58 66L70 52L80 61L88 54L96 66" stroke-width="1.4" opacity=".55"/>
            <path d="M76 88C76 98 92 100 104 96C116 92 126 98 132 104" stroke-width="1.3" stroke-dasharray=".1 4.5"/>
            <path d="{{ $bintang(118, 18, 13) }}" fill="var(--pink)" stroke="none"/>
            <path d="{{ $bintang(26, 96, 5) }}" fill="currentColor" stroke="none" opacity=".55"/>
            @break

        @case('tulis')
            <path d="M30 14H96L112 30V98H30Z" stroke-width="2"/>
            <path d="M96 14V30H112" stroke-width="1.6"/>
            <path d="M42 44H86M42 56H96M42 68H74" stroke-width="1.3" opacity=".45"/>
            <path d="M74 84L94 64L104 74L84 94L72 96Z" stroke-width="1.8" fill="var(--surface, #fffcf6)"/>
            <path d="M88 70L98 80" stroke-width="1.4"/>
            <path d="M104 74C116 70 122 60 128 50" stroke-width="1.3" stroke-dasharray=".1 4.5"/>
            <path d="{{ $bintang(134, 38, 12) }}" fill="var(--pink)" stroke="none"/>
            @break

        @default
            <path d="M20 84L54 34L94 58L138 26" stroke-width="1.3" stroke-dasharray="2 5" opacity=".7"/>
            <path d="M94 58L114 96" stroke-width="1.3" stroke-dasharray="2 5" opacity=".7"/>
            <path d="{{ $bintang(20, 84, 7) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(94, 58, 8) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(138, 26, 6) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(114, 96, 5) }}" stroke-width="1.4"/>
            <path d="{{ $bintang(54, 34, 14) }}" fill="var(--pink)" stroke="none"/>
    @endswitch
</svg>
