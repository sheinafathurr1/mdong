<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Mahasiswa\StoreProjectRequest;
use App\Http\Requests\Mahasiswa\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Models\Application; // Pastikan Model Application di-import
use App\Support\ImageOptimizer;

class ProjectController extends Controller
{
    // Fungsi bantuan untuk mengecek apakah portofolio terkunci
    private function isPortfolioLocked()
    {
        return Application::where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                          ->whereIn('status', ['APPLIED', 'APPROVED'])
                          ->exists();
    }

    public function index()
    {
        $projects = Project::with('photos')
                           ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                           ->latest()
                           ->paginate(9);

        // Cek status kunci untuk dikirim ke View
        $isLocked = $this->isPortfolioLocked();

        return view('mahasiswa.project.index', compact('projects', 'isLocked'));
    }

    public function create()
    {
        if ($this->isPortfolioLocked()) {
            return redirect()->route('mahasiswa.project.index')->with('error', 'Portofolio terkunci! Anda sedang dalam proses pengajuan topik.');
        }

        return view('mahasiswa.project.create');
    }

    public function store(StoreProjectRequest $request)
    {
        if ($this->isPortfolioLocked()) {
            return redirect()->route('mahasiswa.project.index')->with('error', 'Akses ditolak. Portofolio terkunci.');
        }

        $mahasiswaId = Auth::guard('mahasiswa')->id();
        $semuaFoto = $request->file('photos', []);

        // Semua field memakai index baris yang sama (nama_proyek[3], photos[3][], ...),
        // jadi tetap sejajar walau ada baris proyek yang dihapus di tengah
        foreach ($request->nama_proyek as $key => $nama) {
            $project = Project::create([
                'mahasiswa_id' => $mahasiswaId,
                'nama_proyek'  => $nama,
                'tipe_proyek'  => $request->tipe_proyek[$key],
                'teknik'       => $request->teknik[$key] ?? null,
                'metode'       => $request->metode[$key] ?? null,
                'material'     => $request->material[$key] ?? null,
                'narasi'       => $request->narasi[$key],
            ]);

            $this->simpanFoto($project, $semuaFoto[$key] ?? []);
        }

        return redirect()->route('mahasiswa.project.index')->with('success', 'Portofolio berhasil disimpan!');
    }

    public function edit($id)
    {
        if ($this->isPortfolioLocked()) {
            return redirect()->route('mahasiswa.project.index')->with('error', 'Portofolio terkunci! Anda sedang dalam proses pengajuan topik.');
        }

        $project = Project::with('photos')
                          ->where('project_id', $id)
                          ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                          ->firstOrFail();

        return view('mahasiswa.project.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, $id)
    {
        if ($this->isPortfolioLocked()) {
            return redirect()->route('mahasiswa.project.index')->with('error', 'Akses ditolak. Portofolio terkunci.');
        }

        $project = Project::with('photos')
                          ->where('project_id', $id)
                          ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                          ->firstOrFail();

        $hapusIds = collect($request->input('hapus_foto', []))->map(fn ($v) => (int) $v);
        $fotoDihapus = $project->photos->whereIn('photo_id', $hapusIds);
        $fotoBaru = $request->file('photos', []);

        $sisa = $project->photos->count() - $fotoDihapus->count() + count($fotoBaru);
        if ($sisa > Project::MAX_FOTO) {
            return back()->withInput()->withErrors([
                'photos' => 'Maksimal ' . Project::MAX_FOTO . ' foto per proyek. Hapus sebagian foto lama terlebih dahulu.',
            ]);
        }

        $project->update($request->safe()->except(['photos', 'hapus_foto']));

        foreach ($fotoDihapus as $foto) {
            Storage::disk('public')->delete($foto->path);
            $foto->delete();
        }

        $this->simpanFoto($project, $fotoBaru);

        return redirect()->route('mahasiswa.project.index')->with('success', 'Proyek berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if ($this->isPortfolioLocked()) {
            return redirect()->route('mahasiswa.project.index')->with('error', 'Akses ditolak. Portofolio terkunci.');
        }

        $project = Project::with('photos')
                          ->where('project_id', $id)
                          ->where('mahasiswa_id', Auth::guard('mahasiswa')->id())
                          ->firstOrFail();

        Storage::disk('public')->delete($project->photos->pluck('path')->all());

        $project->delete(); // baris project_photos ikut terhapus (cascade)

        return redirect()->route('mahasiswa.project.index')->with('success', 'Proyek berhasil dihapus dari portofolio.');
    }

    // Simpan foto baru (dikompres otomatis) di urutan setelah foto yang sudah ada
    private function simpanFoto(Project $project, array $files): void
    {
        $terakhir = ProjectPhoto::where('project_id', $project->project_id)->max('urutan');
        $urutan = $terakhir === null ? 0 : $terakhir + 1;

        foreach (array_values(array_filter($files)) as $file) {
            /** @var UploadedFile $file */
            $project->photos()->create([
                'path' => ImageOptimizer::store($file, Project::FOLDER_FOTO),
                'urutan' => $urutan++,
            ]);
        }
    }
}
