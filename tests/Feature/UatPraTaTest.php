<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\Project;
use App\Models\TopikInterest;
use App\Support\RichText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

// Tes untuk poin-poin dokumen UAT Pra-TA Evaluation
class UatPraTaTest extends TestCase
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
            'program_studi' => 'S1 Kriya',
            'is_admin' => $isAdmin,
        ]);
    }

    private function mahasiswa(string $nim, array $extra = []): Mahasiswa
    {
        return Mahasiswa::create(array_merge([
            'username' => 'mhs_' . $nim,
            'email' => $nim . '@student.campus.ac.id',
            'password' => 'password123',
            'nama' => 'Mahasiswa ' . $nim,
            'nim' => $nim,
            'program_studi' => 'S1 Kriya',
            'kelas' => 'KR-44-01',
            'angkatan' => '2021',
        ], $extra));
    }

    private function topik(Dosen $dosen, array $extra = []): TopikInterest
    {
        return TopikInterest::create(array_merge([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Topik ' . $dosen->kode,
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 2,
            'limit_applied' => 0,
            'reservasi_applied' => 0,
        ], $extra));
    }

    // ===== ROLE DOSEN 1 & 2: slide presentasi + deskripsi berformat =====

    public function test_dosen_membuat_topik_dengan_slide_dan_deskripsi_berformat(): void
    {
        $dosen = $this->dosen('RKM');

        $this->actingAs($dosen, 'dosen')->post(route('dosen.topik.store'), [
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Inovasi Tekstil Cetak',
            'deskripsi' => '<p>Intro</p><ol><li onclick="alert(1)">Satu</li><li>Dua</li></ol><script>alert(1)</script>',
            'requirement' => '<ul><li>Menguasai <strong>Illustrator</strong></li></ul>',
            'limit_bimbingan' => 3,
            'file_presentasi' => UploadedFile::fake()->create('slide.pdf', 200, 'application/pdf'),
        ])->assertRedirect(route('dosen.dashboard'));

        $topik = TopikInterest::firstOrFail();
        $this->assertSame('<p>Intro</p><ol><li>Satu</li><li>Dua</li></ol>', $topik->deskripsi);
        $this->assertStringEndsWith('.pdf', $topik->file_presentasi);
        Storage::disk('public')->assertExists($topik->file_presentasi);

        // Mahasiswa melihat format list & link slide, tanpa script
        $mhs = $this->mahasiswa('2100001');
        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.topik.show', $topik->topik_id))
            ->assertOk()
            ->assertSee('<ol><li>Satu</li><li>Dua</li></ol>', false)
            ->assertSee('<strong>Illustrator</strong>', false)
            ->assertDontSee('alert(1)', false)
            ->assertSee('Lihat Slide Presentasi');
    }

    public function test_deskripsi_kosong_dari_editor_ditolak_dan_slide_non_presentasi_ditolak(): void
    {
        $dosen = $this->dosen('RKM');

        $this->actingAs($dosen, 'dosen')->post(route('dosen.topik.store'), [
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Topik X',
            'deskripsi' => '<p><br></p>',
            'limit_bimbingan' => 3,
            'file_presentasi' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
        ])->assertSessionHasErrors(['deskripsi', 'file_presentasi']);

        $this->assertSame(0, TopikInterest::count());
    }

    public function test_dosen_bisa_ganti_dan_hapus_slide_saat_edit(): void
    {
        $dosen = $this->dosen('RKM');
        $topik = $this->topik($dosen);

        $this->actingAs($dosen, 'dosen')->put(route('dosen.topik.update', $topik->topik_id), [
            'nama_topik' => 'Topik Baru',
            'deskripsi' => '<p>Baru</p>',
            'limit_bimbingan' => 2,
            'file_presentasi' => UploadedFile::fake()->create('deck.pptx', 300),
        ])->assertRedirect(route('dosen.topik.index'));

        $path = $topik->fresh()->file_presentasi;
        $this->assertStringEndsWith('.pptx', $path);
        Storage::disk('public')->assertExists($path);

        $this->actingAs($dosen, 'dosen')->put(route('dosen.topik.update', $topik->topik_id), [
            'nama_topik' => 'Topik Baru',
            'deskripsi' => '<p>Baru</p>',
            'limit_bimbingan' => 2,
            'hapus_file_presentasi' => '1',
        ]);

        $this->assertNull($topik->fresh()->file_presentasi);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_deskripsi_teks_polos_lama_tetap_aman_dan_rapi(): void
    {
        // Teks polos lama: di-escape & baris baru dipertahankan
        $this->assertSame("IPK &lt; 3.0<br>\n&lt;script&gt;alert(1)&lt;/script&gt;", RichText::toHtml("IPK < 3.0\n<script>alert(1)</script>"));
        // HTML campuran: tag berbahaya dibuang, tag format dipertahankan
        $this->assertSame('<p>ok <strong>2</strong></p>', RichText::toHtml('<p onmouseover="x()">ok <b>2</b></p><script>alert(1)</script>'));
        $this->assertSame('Satu Dua & tiga', RichText::toPlain('<ul><li>Satu</li><li>Dua &amp; tiga</li></ul>'));
    }

    // ===== ROLE DOSEN 3: akses profil mahasiswa setelah diterima =====

    public function test_halaman_bimbingan_menampilkan_akses_profil_dan_link_portofolio(): void
    {
        $dosen = $this->dosen('RKM');
        $topik = $this->topik($dosen, ['limit_applied' => 1, 'reservasi_applied' => 1]);
        $mhs = $this->mahasiswa('2100002', ['url_sosmed' => 'https://behance.net/bunga']);
        $app = Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPROVED', 'tanggal_response' => now()]);

        $this->actingAs($dosen, 'dosen')->get(route('dosen.bimbingan.index'))
            ->assertOk()
            ->assertSee(route('dosen.review.show', $app->application_id))
            ->assertSee('https://behance.net/bunga');

        $this->actingAs($dosen, 'dosen')->get(route('dosen.review.show', $app->application_id))
            ->assertOk()
            ->assertSee($mhs->nama);
    }

    // ===== ADMIN 1: sebaran di dashboard =====

    public function test_dashboard_admin_menampilkan_sebaran_dan_dosen_biasa_tidak(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $dosen = $this->dosen('RKM');
        $topik = $this->topik($dosen, ['nama_topik' => 'Topik Batik', 'limit_bimbingan' => 4]);
        $mhs = $this->mahasiswa('2100003');
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPLIED']);

        $this->actingAs($admin, 'dosen')->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Sebaran Peserta per Topik')
            ->assertSee('Topik Batik')
            ->assertSee('0 / 4');

        $this->actingAs($dosen, 'dosen')->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertDontSee('Sebaran Peserta per Topik');

        $this->actingAs($dosen, 'dosen')->get(route('dosen.prodi.peserta.index'))->assertForbidden();
    }

    // ===== ADMIN 2: assign mahasiswa =====

    public function test_admin_assign_mahasiswa_melepas_pengajuan_lain_dan_menyesuaikan_kuota(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $topikA = $this->topik($this->dosen('AAA'), ['reservasi_applied' => 1]);
        $topikB = $this->topik($this->dosen('BBB'));
        $mhs = $this->mahasiswa('2100004');
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikA->topik_id, 'status' => 'APPLIED']);

        $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.peserta.index'))
            ->assertOk()
            ->assertSee($mhs->nama)
            ->assertSee('Menunggu review');

        $this->actingAs($admin, 'dosen')
            ->from(route('dosen.prodi.peserta.index'))
            ->post(route('dosen.prodi.peserta.assign'), ['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikB->topik_id])
            ->assertRedirect(route('dosen.prodi.peserta.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('application', ['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikA->topik_id]);
        $this->assertDatabaseHas('application', ['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikB->topik_id, 'status' => 'APPROVED']);
        $this->assertSame(0, $topikA->fresh()->reservasi_applied);
        $this->assertSame(1, $topikB->fresh()->limit_applied);
        $this->assertSame(1, $topikB->fresh()->reservasi_applied);

        // Status pengajuan mahasiswa langsung menampilkan hasil assign
        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.application.status'))
            ->assertOk()
            ->assertSee($topikB->nama_topik);
    }

    public function test_admin_assign_ke_topik_yang_pernah_menolak_dan_kuota_penuh(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $topik = $this->topik($this->dosen('AAA'), ['limit_bimbingan' => 1]);
        $mhs1 = $this->mahasiswa('2100005');
        $mhs2 = $this->mahasiswa('2100006');
        Application::create(['mahasiswa_id' => $mhs1->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'REJECTED', 'tanggal_response' => now()]);

        // Baris REJECTED dipakai ulang (tidak melanggar unique mahasiswa+topik)
        $this->actingAs($admin, 'dosen')
            ->post(route('dosen.prodi.peserta.assign'), ['mahasiswa_id' => $mhs1->mahasiswa_id, 'topik_id' => $topik->topik_id])
            ->assertSessionHas('success');
        $this->assertSame(1, Application::where('mahasiswa_id', $mhs1->mahasiswa_id)->count());
        $this->assertSame('APPROVED', Application::where('mahasiswa_id', $mhs1->mahasiswa_id)->value('status'));

        // Kuota sudah penuh -> ditolak
        $this->actingAs($admin, 'dosen')
            ->post(route('dosen.prodi.peserta.assign'), ['mahasiswa_id' => $mhs2->mahasiswa_id, 'topik_id' => $topik->topik_id])
            ->assertSessionHas('error');
        $this->assertSame(0, Application::where('mahasiswa_id', $mhs2->mahasiswa_id)->count());
        $this->assertSame(1, $topik->fresh()->limit_applied);
    }

    // ===== ADMIN 3: hapus mahasiswa bimbingan =====

    public function test_admin_hapus_mahasiswa_bimbingan_mengembalikan_kuota(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $topik = $this->topik($this->dosen('AAA'), ['limit_applied' => 1, 'reservasi_applied' => 1]);
        $mhs = $this->mahasiswa('2100007');
        $app = Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPROVED', 'tanggal_response' => now()]);

        $this->actingAs($admin, 'dosen')
            ->delete(route('dosen.prodi.peserta.destroy', $app->application_id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('application', ['application_id' => $app->application_id]);
        $this->assertSame(0, $topik->fresh()->limit_applied);
        $this->assertSame(0, $topik->fresh()->reservasi_applied);
    }

    // ===== ADMIN 4: export Excel =====

    public function test_admin_export_excel_berisi_topik_nama_dan_nim(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $topik = $this->topik($this->dosen('AAA'), ['nama_topik' => 'Eco Print & Batik', 'limit_applied' => 1, 'reservasi_applied' => 1]);
        $mhs = $this->mahasiswa('0210008', ['nama' => 'Dewi Lestari']);
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPROVED', 'tanggal_response' => now()]);

        $response = $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.peserta.export'));
        $response->assertOk();
        $this->assertStringContainsString('.xlsx', $response->headers->get('content-disposition'));

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($response->getFile()->getPathname()));
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        $this->assertStringContainsString('Eco Print &amp; Batik', $sheet);
        $this->assertStringContainsString('Dewi Lestari', $sheet);
        $this->assertStringContainsString('0210008', $sheet); // NIM tetap teks, 0 di depan tidak hilang
    }

    // ===== MAHASISWA 1: thumbnail proyek =====

    public function test_mahasiswa_upload_thumbnail_proyek_dengan_index_sejajar(): void
    {
        $mhs = $this->mahasiswa('2100009');

        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.project.store'), [
            'nama_proyek' => ['Proyek Tanpa Foto', 'Proyek Dengan Foto'],
            'tipe_proyek' => ['Perancangan', 'Analisa'],
            'narasi' => ['Narasi 1', 'Narasi 2'],
            'thumbnail' => [1 => UploadedFile::fake()->image('foto.jpg', 400, 300)],
        ])->assertRedirect(route('mahasiswa.project.index'));

        $tanpa = Project::where('nama_proyek', 'Proyek Tanpa Foto')->firstOrFail();
        $dengan = Project::where('nama_proyek', 'Proyek Dengan Foto')->firstOrFail();
        $this->assertNull($tanpa->thumbnail_path);
        $this->assertNotNull($dengan->thumbnail_path);
        Storage::disk('public')->assertExists($dengan->thumbnail_path);

        // Ganti thumbnail
        $lama = $dengan->thumbnail_path;
        $this->actingAs($mhs, 'mahasiswa')->put(route('mahasiswa.project.update', $dengan->project_id), [
            'nama_proyek' => 'Proyek Dengan Foto',
            'tipe_proyek' => 'Analisa',
            'narasi' => 'Narasi 2',
            'thumbnail' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('mahasiswa.project.index'));
        Storage::disk('public')->assertMissing($lama);
        $baru = $dengan->fresh()->thumbnail_path;
        Storage::disk('public')->assertExists($baru);

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.project.index'))
            ->assertOk()
            ->assertSee('storage/' . $baru);

        // Hapus proyek ikut menghapus file thumbnail
        $this->actingAs($mhs, 'mahasiswa')->delete(route('mahasiswa.project.destroy', $dengan->project_id));
        Storage::disk('public')->assertMissing($baru);
    }

    public function test_thumbnail_bukan_gambar_ditolak(): void
    {
        $mhs = $this->mahasiswa('2100010');

        $this->actingAs($mhs, 'mahasiswa')->post(route('mahasiswa.project.store'), [
            'nama_proyek' => ['Proyek'],
            'tipe_proyek' => ['Perancangan'],
            'narasi' => ['Narasi'],
            'thumbnail' => [UploadedFile::fake()->create('bukan-gambar.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('thumbnail.0');

        $this->assertSame(0, Project::count());
    }
}
