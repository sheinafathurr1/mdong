<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\Project;
use App\Models\TopikInterest;
use App\Support\ImportMahasiswa;
use App\Support\SimpleXlsxWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// UAT ketiga: impor akun mahasiswa (login NIM + password awal), pengingat ganti password,
// identitas dosen tetap dirahasiakan, dan penggantian istilah teknik/metode.
// Semua data di sini fiktif — daftar mahasiswa asli tidak disimpan di repo.
class PenyesuaianUatKetigaTest extends TestCase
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

    private function dosen(string $kode, string $isAdmin = 'NO', array $extra = []): Dosen
    {
        return Dosen::create(array_merge([
            'username' => 'dosen_' . strtolower($kode),
            'email' => strtolower($kode) . '@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen Rahasia ' . $kode,
            'kode' => $kode,
            'program_studi' => 'S1 Kriya',
            'is_admin' => $isAdmin,
        ], $extra));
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
            'kelas' => 'KR-48-01',
            'angkatan' => '2024',
        ], $extra));
    }

    /** Baris rekap fiktif dengan format seperti file prodi: judul tidak di baris pertama. */
    private function barisContoh(): array
    {
        return [
            ['REKAP PESERTA PRA-TA (CONTOH)'],
            [],
            ['No', 'NIM', 'Nama', 'Kelas', 'IPK'],
            ['1', '9990524000901', 'SITI  NURHALIZA PUTRI', 'kr-48-01', '3.71'],
            ['2', '9990524000902', "dewi o'neil", 'KR-48-02', '3.50'],
            ['3', '12', 'NIM Terlalu Pendek', 'KR-48-01', '3.00'],
            ['4', '9990524000903', '', 'KR-48-01', '3.20'],
            ['', '', '', '', ''],
        ];
    }

    private function fileXlsx(array $baris, string $nama = 'peserta.xlsx'): UploadedFile
    {
        $path = SimpleXlsxWriter::write($baris); // mengembalikan path file sementara

        return new UploadedFile($path, $nama, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_impor_xlsx_membuat_akun_dan_aman_diulang(): void
    {
        $file = $this->fileXlsx($this->barisContoh());

        $hasil = app(ImportMahasiswa::class)->dariFile($file->getRealPath(), 'peserta.xlsx');

        $this->assertSame(2, $hasil['dibuat']);
        $this->assertSame(0, $hasil['sudah_ada']);
        $this->assertCount(2, $hasil['dilewati']); // NIM pendek + nama kosong

        $siti = Mahasiswa::where('nim', '9990524000901')->firstOrFail();
        $this->assertSame('Siti Nurhaliza Putri', $siti->nama);
        $this->assertSame('9990524000901', $siti->username);
        $this->assertSame('KR-48-01', $siti->kelas);
        $this->assertSame('2024', (string) $siti->angkatan);
        $this->assertTrue(ImportMahasiswa::pakaiEmailSementara($siti->email));
        $this->assertTrue(Hash::check('password', $siti->password));
        $this->assertSame("Dewi O'Neil", Mahasiswa::where('nim', '9990524000902')->value('nama'));

        // Diunggah ulang: tidak ada akun ganda, data tidak ditimpa
        $siti->update(['nama' => 'Siti Sudah Diedit']);
        $ulang = app(ImportMahasiswa::class)->dariFile($file->getRealPath(), 'peserta.xlsx');
        $this->assertSame(0, $ulang['dibuat']);
        $this->assertSame(2, $ulang['sudah_ada']);
        $this->assertSame(2, Mahasiswa::count());
        $this->assertSame('Siti Sudah Diedit', $siti->fresh()->nama);
    }

    public function test_impor_csv_dan_helper_nama_angkatan(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($path, "NIM;Nama;Kelas\n1605223901;BUDI   santoso;KR-46-02\n");

        $hasil = app(ImportMahasiswa::class)->dariFile($path, 'peserta.csv');

        $this->assertSame(1, $hasil['dibuat']);
        $budi = Mahasiswa::where('nim', '1605223901')->firstOrFail();
        $this->assertSame('Budi Santoso', $budi->nama);
        $this->assertSame('2022', (string) $budi->angkatan);

        $this->assertSame('Muhammad Al-Fatih', ImportMahasiswa::rapikanNama('  MUHAMMAD   AL-FATIH '));
        $this->assertSame(2024, ImportMahasiswa::tebakAngkatan('KR-48-03', '9990524000001'));
        $this->assertSame(2023, ImportMahasiswa::tebakAngkatan(null, '1605223999'));
    }

    public function test_perintah_artisan_impor(): void
    {
        $file = $this->fileXlsx($this->barisContoh());
        $path = $file->getRealPath() . '.xlsx';
        copy($file->getRealPath(), $path);

        $this->artisan('mahasiswa:import', ['file' => $path])->assertSuccessful();

        $this->assertSame(2, Mahasiswa::count());
    }

    public function test_mahasiswa_login_dengan_nim_dan_password_awal_lalu_diminta_ganti(): void
    {
        $this->mahasiswa('9990524000911', ['username' => 'siti_kriya', 'password' => 'password']);

        $this->post('/login', ['username' => '9990524000911', 'password' => 'password', 'role_type' => 'mahasiswa'])
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticated('mahasiswa');
        $this->assertTrue(session('perlu_ganti_password'));

        $this->get(route('mahasiswa.dashboard'))->assertOk()
            ->assertSee('password awal')
            ->assertSee(route('mahasiswa.profile.index') . '#ganti-password', false);

        $this->put(route('mahasiswa.profile.password'), [
            'password_lama' => 'password',
            'password' => 'rahasiaBaru99',
            'password_confirmation' => 'rahasiaBaru99',
        ])->assertRedirect();
        $this->assertNull(session('perlu_ganti_password'));
        $this->get(route('mahasiswa.dashboard'))->assertOk()->assertDontSee('#ganti-password', false);
    }

    public function test_login_nim_salah_dan_password_biasa_tidak_memunculkan_pengingat(): void
    {
        $this->mahasiswa('9990524000912', ['password' => 'rahasiaLama1']);

        $this->from('/login')->post('/login', ['username' => '9990524000912', 'password' => 'salah123', 'role_type' => 'mahasiswa'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login_error');
        $this->assertGuest('mahasiswa');

        $this->post('/login', ['username' => '9990524000912', 'password' => 'rahasiaLama1', 'role_type' => 'mahasiswa'])
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertNull(session('perlu_ganti_password'));
    }

    public function test_dosen_dengan_password_awal_juga_diingatkan(): void
    {
        $this->dosen('KTF', 'NO', ['password' => 'password']);

        $this->post('/login', ['username' => 'dosen_ktf', 'password' => 'password', 'role_type' => 'dosen'])
            ->assertRedirect(route('dosen.dashboard'));
        $this->assertTrue(session('perlu_ganti_password'));

        $this->get(route('dosen.dashboard'))->assertOk()->assertSee(route('dosen.profile.index') . '#ganti-password', false);

        $this->put(route('dosen.profile.password'), [
            'password_lama' => 'password',
            'password' => 'rahasiaBaru99',
            'password_confirmation' => 'rahasiaBaru99',
        ])->assertRedirect();
        $this->assertNull(session('perlu_ganti_password'));
    }

    public function test_admin_bisa_impor_lewat_halaman_dan_dosen_biasa_tidak(): void
    {
        $admin = $this->dosen('ADM', 'YES');
        $biasa = $this->dosen('BSA');

        $this->actingAs($biasa, 'dosen')
            ->post(route('dosen.prodi.mahasiswa.import'), ['file' => $this->fileXlsx($this->barisContoh())])
            ->assertForbidden();
        $this->assertSame(0, Mahasiswa::count());

        $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.mahasiswa.index'))
            ->assertOk()
            ->assertSee(route('dosen.prodi.mahasiswa.import'), false)
            ->assertSee('name="file"', false);

        $this->actingAs($admin, 'dosen')
            ->post(route('dosen.prodi.mahasiswa.import'), ['file' => $this->fileXlsx($this->barisContoh())])
            ->assertRedirect(route('dosen.prodi.mahasiswa.index'))
            ->assertSessionHas('success')
            ->assertSessionHas('import_dilewati', fn ($dilewati) => count($dilewati) === 2);
        $this->assertSame(2, Mahasiswa::count());

        $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.mahasiswa.index'))
            ->assertOk()
            ->assertSee('Siti Nurhaliza Putri')
            ->assertSee('Email belum diisi');

        $this->actingAs($admin, 'dosen')
            ->post(route('dosen.prodi.mahasiswa.import'), ['file' => UploadedFile::fake()->create('daftar.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('file');
    }

    public function test_mahasiswa_hasil_impor_mengisi_email_sendiri(): void
    {
        $mhs = $this->mahasiswa('9990524000921', ['email' => ImportMahasiswa::emailSementara('9990524000921')]);
        $this->mahasiswa('9990524000922', ['email' => 'dipakai@student.campus.ac.id']);

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.profile.index'))
            ->assertOk()
            ->assertSee('Email akunmu masih sementara')
            ->assertDontSee('value="' . $mhs->email . '"', false);

        $this->actingAs($mhs, 'mahasiswa')
            ->put(route('mahasiswa.profile.update'), ['email' => 'dipakai@student.campus.ac.id'])
            ->assertSessionHasErrors('email');

        $this->actingAs($mhs, 'mahasiswa')
            ->put(route('mahasiswa.profile.update'), ['email' => 'Siti.Baru@Student.Campus.ac.id', 'no_tlp' => '081200000000'])
            ->assertSessionHasNoErrors();
        $this->assertSame('siti.baru@student.campus.ac.id', $mhs->fresh()->email);
    }

    public function test_nama_dosen_tetap_rahasia_setelah_mahasiswa_diterima(): void
    {
        $dosen = $this->dosen('RHS', 'NO', ['link_grup' => 'https://chat.whatsapp.com/contohgrup']);
        $topik = TopikInterest::create([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Wastra Nusantara Kontemporer',
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 3,
            'limit_applied' => 1,
            'reservasi_applied' => 0,
        ]);
        $mhs = $this->mahasiswa('9990524000931');
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPROVED', 'tanggal_submit' => now()->subDay(), 'tanggal_response' => now()]);

        foreach ([route('mahasiswa.dashboard'), route('mahasiswa.application.status')] as $url) {
            $this->actingAs($mhs, 'mahasiswa')->get($url)
                ->assertOk()
                ->assertDontSee('Dosen Rahasia RHS')
                ->assertDontSee('dosen_rhs')
                ->assertDontSee('rhs@campus.ac.id');
        }

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.application.status'))
            ->assertSee('Wastra Nusantara Kontemporer')
            ->assertSee('https://chat.whatsapp.com/contohgrup', false);
    }

    public function test_migrasi_mengganti_istilah_lama(): void
    {
        $mhs = $this->mahasiswa('9990524000941');
        $dosen = $this->dosen('MIG');
        $project = Project::create([
            'mahasiswa_id' => $mhs->mahasiswa_id,
            'nama_proyek' => 'Karya Lama',
            'tipe_proyek' => 'Perancangan',
            'teknik' => 'REKATRAKIT UMUM - WOVEN',
            'metode' => 'ADOBE ILLUSTRATOR',
            'material' => 'MATERIAL ALAMI',
            'narasi' => 'Narasi',
        ]);
        $topikId = DB::table('topik_interest')->insertGetId([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => $this->periode->periode_id,
            'nama_topik' => 'Topik Lama',
            'deskripsi' => 'Deskripsi',
            'limit_bimbingan' => 2,
            'limit_applied' => 0,
            'reservasi_applied' => 0,
            'teknik' => json_encode(['REKATRAKIT UMUM', 'REKALATAR - BATIK']),
            'metode' => json_encode(['KAJIAN BATIK', 'CLO 3D']),
        ], 'topik_id');

        $migrasi = require database_path('migrations/2026_12_23_000000_ganti_istilah_teknik_metode.php');
        $migrasi->up();

        $project->refresh();
        $this->assertSame('REKARAKIT UMUM - WOVEN', $project->teknik);
        $this->assertSame('DIGITAL GRAPHIC DESIGN', $project->metode);

        $topik = DB::table('topik_interest')->where('topik_id', $topikId)->first();
        $this->assertSame(['REKARAKIT UMUM', 'REKALATAR - BATIK'], json_decode($topik->teknik, true));
        $this->assertSame(['KAJIAN WASTRA', 'CLO 3D'], json_decode($topik->metode, true));

        $migrasi->down();
        $this->assertSame('ADOBE ILLUSTRATOR', $project->fresh()->metode);
    }

    public function test_halaman_masuk_dan_manifest_memakai_merek_baru(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('SIHIR KRIYA')
            ->assertSee('Mantra Awal Menuju Riset')
            ->assertSee('brand/caatis.png', false)
            ->assertSee('id="username_mhs"', false)
            ->assertSee('inputmode="numeric"', false);

        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);
        $this->assertSame('SIHIR KRIYA', $manifest['short_name']);
        $this->assertFileExists(public_path('css/sihir.css'));
        $this->assertFileExists(public_path('brand/sihir-kriya-putih.webp'));
    }
}
