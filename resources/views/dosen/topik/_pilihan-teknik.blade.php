{{-- Pilihan Teknik & Metode/Skill Set topik (boleh lebih dari satu). Variabel: $teknikTerpilih, $metodeTerpilih --}}
<style>
    .chip-pilihan .btn { --bs-btn-padding-y: 0.4rem; --bs-btn-padding-x: 0.85rem; --bs-btn-font-size: 0.8rem; --bs-btn-font-weight: 650; border-radius: 999px; min-height: 36px; }
    .chip-pilihan .btn-check:checked + .btn,
    .chip-pilihan .btn-check:checked + .btn:hover { background-color: var(--ink); border-color: var(--ink); color: #fffcf6; }
    .chip-pilihan .btn-check:checked + .btn::before { content: "\2713"; margin-right: 0.35rem; color: var(--pink-glow); }
    .chip-pilihan .btn-check:not(:checked) + .btn:hover { background-color: var(--surface-2); color: var(--text); border-color: var(--border-strong); }
</style>
<fieldset class="mb-4">
    <legend class="form-label">Teknik <span class="text-muted fw-normal">(boleh lebih dari satu)</span></legend>
    <div class="d-flex flex-wrap gap-2 chip-pilihan">
        @foreach(\App\Models\Project::TEKNIK_OPTIONS as $i => $opsi)
            <input type="checkbox" class="btn-check" name="teknik[]" value="{{ $opsi }}" id="teknik-{{ $i }}" autocomplete="off" {{ in_array($opsi, $teknikTerpilih ?? [], true) ? 'checked' : '' }}>
            <label class="btn btn-outline-dark" for="teknik-{{ $i }}">{{ $opsi }}</label>
        @endforeach
    </div>
</fieldset>

<fieldset class="mb-4">
    <legend class="form-label">Metode / skill set <span class="text-muted fw-normal">(boleh lebih dari satu)</span></legend>
    <div class="d-flex flex-wrap gap-2 chip-pilihan">
        @foreach(\App\Models\Project::SKILL_SET_OPTIONS as $i => $opsi)
            <input type="checkbox" class="btn-check" name="metode[]" value="{{ $opsi }}" id="metode-{{ $i }}" autocomplete="off" {{ in_array($opsi, $metodeTerpilih ?? [], true) ? 'checked' : '' }}>
            <label class="btn btn-outline-dark" for="metode-{{ $i }}">{{ $opsi }}</label>
        @endforeach
    </div>
    <div class="form-text">Pilihan sama dengan isian portofolio mahasiswa, supaya mahasiswa mudah mencocokkan karyanya.</div>
</fieldset>
