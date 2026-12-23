{{--
    Satu "lembar" isian karya di form tambah portofolio.
    $i = indeks baris (angka, atau '__I__' untuk template JS); $nomor = nomor tampilan; $bisaHapus = bool
--}}
<fieldset class="lembar-karya" id="project-item-{{ $i }}">
    <legend class="lembar-judul">
        <span class="lembar-nomor" data-nomor>{{ $nomor }}</span>
        <span>Karya {{ $nomor === 1 ? 'pertama' : 'tambahan' }}</span>
        @if($bisaHapus)
            <button type="button" class="btn btn-outline-danger btn-sm ms-auto" onclick="removeProject('{{ $i }}')">
                <i class="bi bi-trash3 me-1"></i> Hapus lembar
            </button>
        @endif
    </legend>

    <div class="row g-3">
        <div class="col-md-8">
            <label for="nama_proyek_{{ $i }}" class="form-label">Judul karya <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_proyek_{{ $i }}" name="nama_proyek[{{ $i }}]" maxlength="255" required>
        </div>
        <div class="col-md-4">
            <label for="tipe_proyek_{{ $i }}" class="form-label">Kategori <span class="text-danger">*</span></label>
            <select class="form-select" id="tipe_proyek_{{ $i }}" name="tipe_proyek[{{ $i }}]" required>
                <option value="" selected disabled>Pilih kategori</option>
                <option value="Perancangan">Perancangan (desain)</option>
                <option value="Analisa">Analisa (kajian)</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="teknik_{{ $i }}" class="form-label">Teknik pengerjaan</label>
            <select class="form-select" id="teknik_{{ $i }}" name="teknik[{{ $i }}]">
                <option value="" selected>Pilih teknik</option>
                @foreach(\App\Models\Project::TEKNIK_OPTIONS as $opsi)
                    <option value="{{ $opsi }}">{{ $opsi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="metode_{{ $i }}" class="form-label">Metode / skill set</label>
            <select class="form-select" id="metode_{{ $i }}" name="metode[{{ $i }}]">
                <option value="" selected>Pilih skill set</option>
                @foreach(\App\Models\Project::SKILL_SET_OPTIONS as $opsi)
                    <option value="{{ $opsi }}">{{ $opsi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="material_{{ $i }}" class="form-label">Material utama</label>
            <select class="form-select" id="material_{{ $i }}" name="material[{{ $i }}]">
                <option value="" selected>Pilih material</option>
                @foreach(\App\Models\Project::MATERIAL_OPTIONS as $opsi)
                    <option value="{{ $opsi }}">{{ $opsi }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label for="photos_{{ $i }}" class="form-label">Foto karya <span class="text-muted fw-normal">(opsional, maks {{ \App\Models\Project::MAX_FOTO }})</span></label>
            <input type="file" class="form-control" id="photos_{{ $i }}" name="photos[{{ $i }}][]" accept="image/jpeg,image/png,image/webp" multiple data-max-files="{{ \App\Models\Project::MAX_FOTO }}">
            <div class="form-text">JPG, PNG, atau WEBP, maks 5 MB per foto — otomatis dikecilkan saat disimpan. Foto pertama jadi sampul.</div>
        </div>

        <div class="col-12">
            <label for="narasi_{{ $i }}" class="form-label">Narasi karya <span class="text-danger">*</span></label>
            <textarea class="form-control" id="narasi_{{ $i }}" name="narasi[{{ $i }}]" rows="5" required placeholder="Latar belakang, proses, dan hasil akhir karya ini."></textarea>
        </div>
    </div>
</fieldset>
