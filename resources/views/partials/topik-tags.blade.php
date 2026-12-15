{{-- Badge Teknik & Metode/Skill Set sebuah topik. Variabel: $topik, $ringkas (opsional, untuk kartu) --}}
@php
    $teknikTopik = $topik->teknik ?? [];
    $metodeTopik = $topik->metode ?? [];
@endphp
@if($ringkas ?? false)
    @php $semua = array_merge($teknikTopik, $metodeTopik); @endphp
    @if($semua)
        <div class="d-flex flex-wrap gap-1 mb-3">
            @foreach(array_slice($semua, 0, 3) as $tag)
                <span class="badge bg-light text-dark border rounded-pill fw-medium" style="font-size: 0.68rem;">{{ $tag }}</span>
            @endforeach
            @if(count($semua) > 3)
                <span class="badge bg-light text-muted border rounded-pill fw-medium" style="font-size: 0.68rem;">+{{ count($semua) - 3 }}</span>
            @endif
        </div>
    @endif
@else
    <div class="row g-3">
        <div class="col-md-6">
            <div class="text-muted small fw-bold text-uppercase mb-2">Teknik</div>
            @forelse($teknikTopik as $tag)
                <span class="badge bg-dark rounded-pill fw-medium me-1 mb-1 px-3 py-2">{{ $tag }}</span>
            @empty
                <span class="small text-muted fst-italic">Tidak ditentukan</span>
            @endforelse
        </div>
        <div class="col-md-6">
            <div class="text-muted small fw-bold text-uppercase mb-2">Metode / Skill Set</div>
            @forelse($metodeTopik as $tag)
                <span class="badge bg-light text-dark border rounded-pill fw-medium me-1 mb-1 px-3 py-2">{{ $tag }}</span>
            @empty
                <span class="small text-muted fst-italic">Tidak ditentukan</span>
            @endforelse
        </div>
    </div>
@endif
