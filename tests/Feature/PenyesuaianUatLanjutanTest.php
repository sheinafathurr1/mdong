<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Models\TopikInterest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Tes untuk penyesuaian lanjutan: galeri & kompres foto, pembersihan foto periode lama,
// penghapusan link portofolio, edit profil dosen, teknik & skill set di topik.
class PenyesuaianUatLanjutanTest extends TestCase
{
    use RefreshDatabase;

    private Periode $periode;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->periode = Periode::create([
            'nama_kode' => 'PRA TA GENAP 2026/2027',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);
    }

    private function dosen(string $kode, string $isAdmin = 'NO'): Dosen
    {
        return Dosen::create([
            'username' => 'dosen_' . strtolower($kode),
            'email' => strtolower($kode) . '@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen ' . $kode,
            'kode' => $kode,
            'nip' => '1990' . strlen($kode) . crc32($kode),
            'program_studi' => 'S1 Kriya',
            'is_admin' => $isAdmin,
        ]);
    }

    private function mahasiswa(string $nim): Mahasiswa
    {
        return Mahasiswa::create([
            'username' => 'mhs_' . $nim,
            'email' => $nim . '@student.campus.ac.id',
            'password' => 'password123',
            'nama' => 'Mahasiswa ' . $nim,
            'nim' => $nim,
            'program_studi' => 'S1 Kriya',
            'angkatan' => '2021',
        ]);
    }

    private function topik(Dosen $dosen, ?Periode $periode = null): TopikInterest
    {
        return TopikInterest::create([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => ($periode ?? $this->periode)->periode_id,
            'nama_topik' => 'Topik ' . $dosen->kode,
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 3,
        ]);
    }

    private function proyekDenganFoto(Mahasiswa $mhs, int $jumlahFoto = 1): Project
    {
        $project = Project::create([
            'mahasiswa_id' => $mhs->mahasiswa_id,
            'tipe_proyek' => 'Perancangan',
            'nama_proyek' => 'Proyek ' . $mhs->nim,
            'narasi' => 'Narasi',
        ]);

        for ($i = 0; $i < $jumlahFoto; $i++) {
            $path = Project::FOLDER_FOTO . "/{$mhs->nim}-{$i}.jpg";
            Storage::disk('public')->put($path, str_repeat('x', 1000));
            $project->photos()->create(['path' => $path, 'urutan' => $i]);
        }

        return $project;
    }

    // ===== Galeri foto proyek + kompres otomatis =====

    public function test_galeri_foto_disimpan_per_baris_dan_dikompres(): void
    {
        $mhs = $this->mahasiswa('2100001');

        // Baris 1 dihapus di browser, jadi index yang terkirim 0 dan 2
        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.project.store'), [
            'nama_proyek' => [0 => 'Tanpa Foto', 2 => 'Dengan Foto'],
            'tipe_proyek' => [0 => 'Perancangan', 2 => 'Analisa'],
            'metode' => [0 => 'CLO 3D', 2 => 'KAJIAN WASTRA'],
            'narasi' => [0 => 'Narasi A', 2 => 'Narasi B'],
            'photos' => [2 => [
                UploadedFile::fake()->image('besar.jpg', 3000, 2000),
                UploadedFile::fake()->image('transparan.png', 800, 600),
            ]],
        ])->assertRedirect(route('mahasiswa.project.index'));

        $tanpa = Project::where('nama_proyek', 'Tanpa Foto')->firstOrFail();
        $dengan = Project::where('nama_proyek', 'Dengan Foto')->firstOrFail();
        $this->assertSame(0, $tanpa->photos()->count());
        $this->assertSame(2, $dengan->photos()->count());

        foreach ($dengan->photos as $foto) {
            $this->assertStringEndsWith('.jpg', $foto->path);
            [$w, $h] = getimagesize(Storage::disk('public')->path($foto->path));
            $this->assertLessThanOrEqual(1280, max($w, $h));
        }
        [$w, $h] = getimagesize(Storage::disk('public')->path($dengan->photos[0]->path));
        $this->assertSame([1280, 853], [$w, $h]); // 3000x2000 dikecilkan proporsional

        // Kartu portofolio menampilkan sampul, jumlah foto & skill set
        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.project.index'))
            ->assertOk()
            ->assertSee('storage/' . $dengan->photos[0]->path)
            ->assertSee('2 foto')
            ->assertSee('Skill Set')
            ->assertSee('KAJIAN WASTRA');
    }

    public function test_maksimal_lima_foto_per_proyek(): void
    {
        $mhs = $this->mahasiswa('2100002');
        $enam = array_map(fn ($i) => UploadedFile::fake()->image("f{$i}.jpg", 100, 100), range(1, 6));

        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.project.store'), [
            'nama_proyek' => ['Proyek'], 'tipe_proyek' => ['Perancangan'], 'narasi' => ['N'],
            'photos' => [$enam],
        ])->assertSessionHasErrors('photos.0');
        $this->assertSame(0, Project::count());

        // Edit: 4 foto lama + 2 baru = 6 -> ditolak; hapus 1 lama + 2 baru = 5 -> boleh
        $project = $this->proyekDenganFoto($mhs, 4);
        $baru = fn () => [UploadedFile::fake()->image('a.jpg', 50, 50), UploadedFile::fake()->image('b.jpg', 50, 50)];
        $data = ['nama_proyek' => 'Proyek', 'tipe_proyek' => 'Perancangan', 'narasi' => 'N'];

        $this->actingAs($mhs, 'mahasiswa')->put(route('mahasiswa.project.update', $project->project_id), $data + ['photos' => $baru()])
            ->assertSessionHasErrors('photos');
        $this->assertSame(4, $project->photos()->count());

        $dihapus = $project->photos()->first();
        $this->actingAs($mhs, 'mahasiswa')->put(route('mahasiswa.project.update', $project->project_id), $data + [
            'photos' => $baru(),
            'hapus_foto' => [$dihapus->photo_id],
        ])->assertRedirect(route('mahasiswa.project.index'));

        $this->assertSame(5, $project->photos()->count());
        Storage::disk('public')->assertMissing($dihapus->path);
        $this->assertSame([1, 2, 3, 4, 5], $project->photos()->pluck('urutan')->all());

        // Hapus proyek ikut menghapus semua file fotonya
        $paths = $project->photos()->pluck('path');
        $this->actingAs($mhs, 'mahasiswa')->delete(route('mahasiswa.project.destroy', $project->project_id));
        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertSame(0, ProjectPhoto::count());
    }

    public function test_foto_bukan_gambar_ditolak(): void
    {
        $mhs = $this->mahasiswa('2100003');

        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.project.store'), [
            'nama_proyek' => ['Proyek'], 'tipe_proyek' => ['Perancangan'], 'narasi' => ['N'],
            'photos' => [[UploadedFile::fake()->create('bukan.pdf', 10, 'application/pdf')]],
        ])->assertSessionHasErrors('photos.0.0');
    }

    public function test_perintah_kompres_foto_lama(): void
    {
        $mhs = $this->mahasiswa('2100004');
        $project = $this->proyekDenganFoto($mhs, 0);

        $besar = UploadedFile::fake()->image('lama.png', 2500, 2500);
        $pathLama = $besar->storeAs('thumbnail-proyek', 'lama.png', 'public');
        $project->photos()->create(['path' => $pathLama, 'urutan' => 0]);
        $mhs->update(['visual_path' => UploadedFile::fake()->image('profil.png', 2000, 2000)->storeAs('profil-mahasiswa', 'p.png', 'public')]);

        $this->artisan('foto:kompres')->assertSuccessful();

        $pathBaru = $project->photos()->first()->path;
        $this->assertStringStartsWith(Project::FOLDER_FOTO . '/', $pathBaru);
        $this->assertStringEndsWith('.jpg', $pathBaru);
        Storage::disk('public')->assertMissing($pathLama);
        $this->assertStringEndsWith('.jpg', $mhs->fresh()->visual_path);
    }

    // ===== Link portofolio tidak lagi wajib =====

    public function test_mahasiswa_bisa_apply_tanpa_link_portofolio(): void
    {
        $mhs = $this->mahasiswa('2100005');
        $this->proyekDenganFoto($mhs, 0);
        $topik = $this->topik($this->dosen('AAA'));

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.project.index'))
            ->assertOk()
            ->assertDontSee('Link Portofolio Wajib Diisi');

        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.topik.apply', $topik->topik_id))
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertDatabaseHas('application', ['mahasiswa_id' => $mhs->mahasiswa_id, 'status' => 'APPLIED']);
    }

    // ===== Teknik & metode/skill set di topik (multi-pilih) =====

    public function test_topik_menyimpan_beberapa_teknik_dan_skill_set(): void
    {
        $dosen = $this->dosen('RKM');

        $this->actingAs($dosen, 'dosen')->post(route('dosen.topik.store'), [
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Inovasi Batik',
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 3,
            'teknik' => ['REKALATAR - ECO PRINT', 'REKALATAR - BATIK'],
            'metode' => ['KAJIAN WASTRA'],
        ])->assertRedirect(route('dosen.dashboard'));

        $topik = TopikInterest::firstOrFail();
        // Disimpan mengikuti urutan daftar baku
        $this->assertSame(['REKALATAR - BATIK', 'REKALATAR - ECO PRINT'], $topik->teknik);
        $this->assertSame(['KAJIAN WASTRA'], $topik->metode);

        $mhs = $this->mahasiswa('2100006');
        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.topik.show', $topik->topik_id))
            ->assertOk()->assertSee('REKALATAR - ECO PRINT')->assertSee('KAJIAN WASTRA');
        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.topik.index'))
            ->assertOk()->assertSee('REKALATAR - BATIK');

        // Opsi di luar daftar ditolak
        $this->actingAs($dosen, 'dosen')->put(route('dosen.topik.update', $topik->topik_id), [
            'nama_topik' => 'Inovasi Batik', 'deskripsi' => '<p>D</p>', 'limit_bimbingan' => 3,
            'teknik' => ['TEKNIK NGAWUR'],
        ])->assertSessionHasErrors('teknik.0');

        // Semua pilihan dikosongkan -> null
        $this->actingAs($dosen, 'dosen')->put(route('dosen.topik.update', $topik->topik_id), [
            'nama_topik' => 'Inovasi Batik', 'deskripsi' => '<p>D</p>', 'limit_bimbingan' => 3,
        ])->assertRedirect(route('dosen.topik.index'));
        $this->assertNull($topik->fresh()->teknik);
    }

    // ===== Profil dosen =====

    public function test_dosen_edit_data_diri_dan_foto_dikompres(): void
    {
        $dosen = $this->dosen('RKM');
        $lain = $this->dosen('BYA');

        $this->actingAs($dosen, 'dosen')->put(route('dosen.profile.update'), [
            'nama' => 'Dr. Rina Kusuma, M.Sn.',
            'email' => 'rina@campus.ac.id',
            'kode' => 'rkm2',
            'nip' => '199001012015012001',
            'no_tlp' => '0812',
            'link_grup' => 'https://t.me/grup',
        ])->assertSessionHas('success');

        $dosen->refresh();
        $this->assertSame('Dr. Rina Kusuma, M.Sn.', $dosen->nama);
        $this->assertSame('RKM2', $dosen->kode);
        $this->assertSame('rina@campus.ac.id', $dosen->email);

        // Kode & email milik dosen lain ditolak
        $this->actingAs($dosen, 'dosen')->put(route('dosen.profile.update'), [
            'nama' => 'X', 'email' => $lain->email, 'kode' => $lain->kode,
        ])->assertSessionHasErrors(['email', 'kode']);

        // Upload foto saja tidak mengosongkan data lain, dan fotonya dikompres
        $this->actingAs($dosen, 'dosen')->put(route('dosen.profile.update'), [
            'photo' => UploadedFile::fake()->image('profil.png', 2400, 1800),
        ])->assertSessionHas('success');
        $dosen->refresh();
        $this->assertSame('RKM2', $dosen->kode);
        $this->assertStringEndsWith('.jpg', $dosen->visual_path);
        [$w] = getimagesize(Storage::disk('public')->path($dosen->visual_path));
        $this->assertSame(1280, $w);

        $this->actingAs($dosen, 'dosen')->get(route('dosen.profile.index'))
            ->assertOk()->assertSee('Ganti Password')->assertSee('Dr. Rina Kusuma, M.Sn.');
    }

    public function test_dosen_ganti_password(): void
    {
        $dosen = $this->dosen('RKM');

        $this->actingAs($dosen, 'dosen')->put(route('dosen.profile.password'), [
            'password_lama' => 'salah',
            'password' => 'passwordBaru1',
            'password_confirmation' => 'passwordBaru1',
        ])->assertSessionHasErrors('password_lama');

        $this->actingAs($dosen, 'dosen')->put(route('dosen.profile.password'), [
            'password_lama' => 'password123',
            'password' => 'passwordBaru1',
            'password_confirmation' => 'passwordBaru1',
        ])->assertSessionHas('success');

        $this->assertTrue(Auth::guard('dosen')->validate(['username' => $dosen->username, 'password' => 'passwordBaru1']));
        $this->assertFalse(Auth::guard('dosen')->validate(['username' => $dosen->username, 'password' => 'password123']));
    }

    // ===== Pembersihan foto periode lama =====

    public function test_admin_bersihkan_foto_periode_yang_sudah_berakhir(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $lama = Periode::create([
            'nama_kode' => 'PRA TA GANJIL 2025/2026',
            'start_date' => now()->subMonths(8)->toDateString(),
            'end_date' => now()->subMonths(5)->toDateString(),
            'is_active' => false,
        ]);
        $topikLama = $this->topik($this->dosen('AAA'), $lama);
        $topikAktif = $this->topik($this->dosen('BBB'));

        // Diterima di periode lama -> fotonya dibersihkan
        $mhsLama = $this->mahasiswa('2000001');
        $proyekLama = $this->proyekDenganFoto($mhsLama, 2);
        Application::create(['mahasiswa_id' => $mhsLama->mahasiswa_id, 'topik_id' => $topikLama->topik_id, 'status' => 'APPROVED']);

        // Diterima di periode lama tapi mendaftar lagi di periode aktif -> fotonya aman
        $mhsUlang = $this->mahasiswa('2000002');
        $proyekUlang = $this->proyekDenganFoto($mhsUlang, 1);
        Application::create(['mahasiswa_id' => $mhsUlang->mahasiswa_id, 'topik_id' => $topikLama->topik_id, 'status' => 'APPROVED']);
        Application::create(['mahasiswa_id' => $mhsUlang->mahasiswa_id, 'topik_id' => $topikAktif->topik_id, 'status' => 'APPLIED']);

        // Hanya mendaftar (tidak diterima) di periode lama -> fotonya aman
        $mhsDitolak = $this->mahasiswa('2000003');
        $proyekDitolak = $this->proyekDenganFoto($mhsDitolak, 1);
        Application::create(['mahasiswa_id' => $mhsDitolak->mahasiswa_id, 'topik_id' => $topikLama->topik_id, 'status' => 'REJECTED']);

        $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.periode.index'))
            ->assertOk()
            ->assertSee('Penyimpanan File Upload')
            ->assertSee('PRA TA GANJIL 2025/2026')
            ->assertSee('2 foto');

        // Periode yang belum berakhir tidak boleh dibersihkan
        $this->actingAs($admin, 'dosen')->post(route('dosen.prodi.periode.bersihkan-foto', $this->periode->periode_id))
            ->assertSessionHas('error');

        $pathLama = $proyekLama->photos()->pluck('path');
        $this->actingAs($admin, 'dosen')->post(route('dosen.prodi.periode.bersihkan-foto', $lama->periode_id))
            ->assertSessionHas('success');

        $this->assertSame(0, $proyekLama->photos()->count());
        foreach ($pathLama as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertDatabaseHas('project', ['project_id' => $proyekLama->project_id]); // data proyek tetap
        $this->assertSame(1, $proyekUlang->photos()->count());
        $this->assertSame(1, $proyekDitolak->photos()->count());

        // Dosen biasa tidak bisa
        $this->actingAs($this->dosen('CCC'), 'dosen')
            ->post(route('dosen.prodi.periode.bersihkan-foto', $lama->periode_id))
            ->assertForbidden();
    }
}
