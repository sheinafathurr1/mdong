{{-- Tag Teknik & Metode/Skill Set sebuah topik. Variabel: $topik, $ringkas (opsional, untuk daftar) --}}
@php
    $teknikTopik = $topik->teknik ?? [];
    $metodeTopik = $topik->metode ?? [];
@endphp
@if($ringkas ?? false)
    @php $semua = array_merge($teknikTopik, $metodeTopik); @endphp
    @if($semua)
        <div class="d-flex flex-wrap gap-1">
            @foreach(array_slice($teknikTopik, 0, 2) as $tag)
                <span class="chip chip-tinta">{{ $tag }}</span>
            @endforeach
            @foreach(array_slice($metodeTopik, 0, max(0, 3 - min(2, count($teknikTopik)))) as $tag)
                <span class="chip">{{ $tag }}</span>
            @endforeach
            @php $tampil = min(2, count($teknikTopik)) + min(max(0, 3 - min(2, count($teknikTopik))), count($metodeTopik)); @endphp
            @if(count($semua) > $tampil)
                <span class="chip text-muted">+{{ count($semua) - $tampil }}</span>
            @endif
        </div>
    @endif
@else
    <div class="row g-3">
        <div class="col-md-6">
            <div class="stat-label mb-2">Teknik</div>
            <div class="d-flex flex-wrap gap-1">
                @forelse($teknikTopik as $tag)
                    <span class="chip chip-tinta">{{ $tag }}</span>
                @empty
                    <span class="small text-muted fst-italic">Tidak ditentukan</span>
                @endforelse
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-label mb-2">Metode / Skill Set</div>
            <div class="d-flex flex-wrap gap-1">
                @forelse($metodeTopik as $tag)
                    <span class="chip">{{ $tag }}</span>
                @empty
                    <span class="small text-muted fst-italic">Tidak ditentukan</span>
                @endforelse
            </div>
        </div>
    </div>
@endif
