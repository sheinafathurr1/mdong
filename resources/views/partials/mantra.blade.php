{{--
    Urutan mantra (langkah status) ala SIHIR KRIYA.
    $langkah = [['nama' => 'Diajukan', 'ket' => '12 Des 2026', 'state' => 'selesai|aktif|menunggu|gagal'], ...]
--}}
<ol class="mantra" aria-label="{{ $label ?? 'Tahapan' }}">
    @foreach($langkah as $l)
        @php $state = $l['state'] ?? 'menunggu'; @endphp
        <li class="{{ $state }}" @if($state === 'aktif') aria-current="step" @endif>
            <span class="mantra-titik" aria-hidden="true">
                @if($state === 'gagal')
                    <i class="bi bi-x-lg"></i>
                @elseif($state === 'selesai')
                    <i class="bi bi-check-lg"></i>
                @else
                    <span class="sparkle"></span>
                @endif
            </span>
            <div class="mantra-nama">{{ $l['nama'] }}</div>
            @if(!empty($l['ket']))<p class="mantra-ket">{{ $l['ket'] }}</p>@endif
            <span class="visually-hidden">
                — {{ ['selesai' => 'selesai', 'aktif' => 'tahap saat ini', 'menunggu' => 'belum', 'gagal' => 'tidak lolos'][$state] ?? '' }}
            </span>
        </li>
    @endforeach
</ol>
