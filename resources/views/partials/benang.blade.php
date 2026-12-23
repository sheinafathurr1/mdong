{{--
    Meter kuota "benang": jahitan putus-putus yang terisi benang utuh.
    Variabel: $terisi, $total, $label (opsional), $angka (opsional, default true: tampilkan baris angka)
--}}
@php
    $total = max((int) $total, 0);
    $terisi = max((int) $terisi, 0);
    $persen = $total > 0 ? min(100, round($terisi / $total * 100)) : 0;
    $penuh = $total > 0 && $terisi >= $total;
@endphp
<div class="benang-wrap">
    @if($angka ?? true)
        <div class="benang-angka">
            <span>{{ $label ?? 'Kuota terisi' }}</span>
            <span><strong>{{ $terisi }}</strong> / {{ $total }}</span>
        </div>
    @endif
    <div class="benang {{ $penuh ? 'penuh' : '' }} {{ $terisi === 0 ? 'kosong' : '' }}" style="--isi: {{ $persen }}%;"
         role="meter" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ min($terisi, $total) }}"
         aria-label="{{ $label ?? 'Kuota terisi' }}: {{ $terisi }} dari {{ $total }}"></div>
</div>
