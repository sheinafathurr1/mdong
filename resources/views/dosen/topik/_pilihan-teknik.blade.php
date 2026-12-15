{{-- Pilihan Teknik & Metode/Skill Set topik (boleh lebih dari satu). Variabel: $teknikTerpilih, $metodeTerpilih --}}
<style>
    /* Chip terpilih tetap gelap walau kursor masih di atasnya, plus tanda centang */
    .chip-pilihan .btn-check:checked + .btn,
    .chip-pilihan .btn-check:checked + .btn:hover { background-color: #0f172a; border-color: #0f172a; color: #fff; }
    .chip-pilihan .btn-check:checked + .btn::before { content: '\2713  '; font-weight: 700; }
    .chip-pilihan .btn-check:not(:checked) + .btn:hover { background-color: #f1f5f9; color: #0f172a; }
</style>
<div class="mb-4">
    <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Teknik <span class="text-muted fw-normal text-lowercase">(boleh pilih lebih dari satu)</span></label>
    <div class="d-flex flex-wrap gap-2 chip-pilihan">
        @foreach(\App\Models\Project::TEKNIK_OPTIONS as $i => $opsi)
            <input type="checkbox" class="btn-check" name="teknik[]" value="{{ $opsi }}" id="teknik-{{ $i }}" autocomplete="off" {{ in_array($opsi, $teknikTerpilih ?? [], true) ? 'checked' : '' }}>
            <label class="btn btn-sm btn-outline-dark rounded-pill px-3" for="teknik-{{ $i }}">{{ $opsi }}</label>
        @endforeach
    </div>
</div>

<div class="mb-4">
    <label class="form-label fw-bold text-muted small text-uppercase tracking-wide">Metode / Skill Set <span class="text-muted fw-normal text-lowercase">(boleh pilih lebih dari satu)</span></label>
    <div class="d-flex flex-wrap gap-2 chip-pilihan">
        @foreach(\App\Models\Project::SKILL_SET_OPTIONS as $i => $opsi)
            <input type="checkbox" class="btn-check" name="metode[]" value="{{ $opsi }}" id="metode-{{ $i }}" autocomplete="off" {{ in_array($opsi, $metodeTerpilih ?? [], true) ? 'checked' : '' }}>
            <label class="btn btn-sm btn-outline-dark rounded-pill px-3" for="metode-{{ $i }}">{{ $opsi }}</label>
        @endforeach
    </div>
    <div class="form-text mt-2 small text-muted"><i class="bi bi-info-circle me-1"></i> Pilihan sama dengan isian portofolio mahasiswa, supaya mahasiswa mudah mencocokkan karyanya dengan topik Anda.</div>
</div>
