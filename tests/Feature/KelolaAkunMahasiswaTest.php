<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\Project;
use App\Models\TopikInterest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Admin Prodi: kelola akun mahasiswa + mahasiswa ganti password sendiri
class KelolaAkunMahasiswaTest extends TestCase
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

    private function admin(): Dosen
    {
        return $this->dosen('ADM', 'YES');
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
            'no_tlp' => '081234567890',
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

    private function dataEdit(Mahasiswa $mhs, array $ubah = []): array
    {
        return array_merge([
            'nama' => $mhs->nama,
            'nim' => $mhs->nim,
            'angkatan' => $mhs->angkatan,
            'kelas' => $mhs->kelas,
            'no_tlp' => $mhs->no_tlp,
            'email' => $mhs->email,
            'username' => $mhs->username,
        ], $ubah);
    }

    // ===== Hak akses =====

    public function test_hanya_admin_prodi_yang_bisa_membuka_kelola_akun(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->get(route('dosen.prodi.mahasiswa.index'))->assertRedirect('/login');

        $this->actingAs($mhs, 'mahasiswa')
            ->get(route('dosen.prodi.mahasiswa.index'))
            ->assertRedirect('/login');

        $this->actingAs($this->dosen('AAA'), 'dosen')
            ->get(route('dosen.prodi.mahasiswa.index'))
            ->assertForbidden();

        $this->actingAs($this->dosen('BBB'), 'dosen')
            ->delete(route('dosen.prodi.mahasiswa.destroy', $mhs->mahasiswa_id))
            ->assertForbidden();
        $this->assertDatabaseHas('mahasiswa', ['mahasiswa_id' => $mhs->mahasiswa_id]);
    }

    public function test_menu_akun_mahasiswa_hanya_tampil_untuk_admin(): void
    {
        $this->actingAs($this->admin(), 'dosen')
            ->get(route('dosen.dashboard'))
            ->assertSee(route('dosen.prodi.mahasiswa.index'), false);

        $this->actingAs($this->dosen('AAA'), 'dosen')
            ->get(route('dosen.dashboard'))
            ->assertDontSee(route('dosen.prodi.mahasiswa.index'), false);
    }

    // ===== Daftar & pencarian =====

    public function test_daftar_akun_menampilkan_status_dan_bisa_dicari(): void
    {
        $admin = $this->admin();
        $topik = $this->topik($this->dosen('AAA'), ['nama_topik' => 'Kriya Tekstil Berkelanjutan', 'limit_applied' => 1, 'reservasi_applied' => 1]);
        $dibimbing = $this->mahasiswa('2100001', ['nama' => 'Budi Santoso']);
        $this->mahasiswa('2100002', ['nama' => 'Citra Lestari', 'angkatan' => '2022']);
        Application::create(['mahasiswa_id' => $dibimbing->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPROVED']);

        $this->actingAs($admin, 'dosen')
            ->get(route('dosen.prodi.mahasiswa.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Citra Lestari')
            ->assertSee('Kriya Tekstil Berkelanjutan')
            ->assertSee('Belum mendaftar');

        $this->actingAs($admin, 'dosen')
            ->get(route('dosen.prodi.mahasiswa.index', ['q' => '2100002']))
            ->assertOk()
            ->assertSee('Citra Lestari')
            ->assertDontSee('Budi Santoso');

        $this->actingAs($admin, 'dosen')
            ->get(route('dosen.prodi.mahasiswa.index', ['angkatan' => '2021']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Lestari');
    }

    // ===== Edit data =====

    public function test_admin_memperbaiki_data_salah_ketik(): void
    {
        $mhs = $this->mahasiswa('2100001', ['nama' => 'Budi Santso']);
        $admin = $this->admin();

        $this->actingAs($admin, 'dosen')
            ->get(route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id))
            ->assertOk()
            ->assertSee('Budi Santso');

        $this->actingAs($admin, 'dosen')
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs, [
                'nama' => '  Budi   Santoso ',
                'nim' => '1605 2100 01',
                'kelas' => 'kr-44-02',
                'email' => 'Budi@Student.Campus.ac.id',
                'username' => 'Budi_S',
                'no_tlp' => '',
            ]))
            ->assertRedirect(route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id))
            ->assertSessionHas('success');

        $mhs->refresh();
        $this->assertSame('Budi Santoso', $mhs->nama);
        $this->assertSame('1605210001', $mhs->nim);
        $this->assertSame('KR-44-02', $mhs->kelas);
        $this->assertSame('budi@student.campus.ac.id', $mhs->email);
        $this->assertSame('budi_s', $mhs->username);
        $this->assertNull($mhs->no_tlp);

        // Password tidak ikut berubah
        $this->assertTrue(Hash::check('password123', $mhs->password));
    }

    public function test_simpan_tanpa_perubahan_tidak_bentrok_dengan_data_sendiri(): void
    {
        $mhs = $this->mahasiswa('2100001', ['nama' => 'Siti Aminah']);

        $this->actingAs($this->admin(), 'dosen')
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');
    }

    public function test_akun_lama_dengan_format_berbeda_tetap_bisa_diedit_admin(): void
    {
        // Akun buatan seeder/sebelum ada registrasi: nama berangka, username bertitik,
        // kelas berformat lain, belum ada nomor WA, angkatan lama.
        $mhs = $this->mahasiswa('2100001', [
            'nama' => 'Mahasiswa Test 1',
            'username' => 'mhs.test1',
            'kelas' => 'KRIYA/01',
            'no_tlp' => null,
            'angkatan' => '2015',
        ]);

        $this->actingAs($this->admin(), 'dosen')
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs, ['email' => 'baru@student.campus.ac.id']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame('baru@student.campus.ac.id', $mhs->fresh()->email);
        $this->assertSame('mhs.test1', $mhs->fresh()->username);
    }

    public function test_edit_ditolak_jika_nim_username_email_dipakai_akun_lain(): void
    {
        $mhs = $this->mahasiswa('2100001');
        $lain = $this->mahasiswa('2100002');

        $this->actingAs($this->admin(), 'dosen')
            ->from(route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id))
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs, [
                'nim' => $lain->nim,
                'username' => strtoupper($lain->username),
                'email' => $lain->email,
            ]))
            ->assertRedirect(route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id))
            ->assertSessionHasErrors(['nim', 'username', 'email']);

        $this->assertSame('2100001', $mhs->fresh()->nim);
    }

    public function test_edit_menolak_format_yang_salah(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->actingAs($this->admin(), 'dosen')
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs, [
                'nim' => '12AB',
                'no_tlp' => '12345',
                'username' => 'ab',
                'email' => 'bukan-email',
                'angkatan' => (string) (now()->year + 1),
            ]))
            ->assertSessionHasErrors(['nim', 'no_tlp', 'username', 'email', 'angkatan']);

        $this->actingAs($this->dosen('ADM2', 'YES'), 'dosen')
            ->put(route('dosen.prodi.mahasiswa.update', $mhs->mahasiswa_id), $this->dataEdit($mhs, ['username' => 'pakai spasi']))
            ->assertSessionHasErrors('username');
    }

    public function test_akun_yang_tidak_ada_mengembalikan_404(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'dosen')->get(route('dosen.prodi.mahasiswa.edit', 999))->assertNotFound();
        $this->actingAs($admin, 'dosen')->delete(route('dosen.prodi.mahasiswa.destroy', 999))->assertNotFound();
    }

    // ===== Reset password =====

    public function test_admin_reset_password_lalu_mahasiswa_login_dengan_password_baru(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->actingAs($this->admin(), 'dosen')
            ->put(route('dosen.prodi.mahasiswa.password', $mhs->mahasiswa_id), [
                'password_baru' => 'BaruSekali9',
                'password_baru_confirmation' => 'BaruSekali9',
            ])
            ->assertRedirect(route('dosen.prodi.mahasiswa.edit', $mhs->mahasiswa_id))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('BaruSekali9', $mhs->fresh()->password));

        auth('dosen')->logout();
        $this->post('/login', ['role_type' => 'mahasiswa', 'username' => $mhs->username, 'password' => 'BaruSekali9'])
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mhs->fresh(), 'mahasiswa');
    }

    public function test_reset_password_ditolak_jika_terlalu_pendek_atau_tidak_sama(): void
    {
        $mhs = $this->mahasiswa('2100001');
        $admin = $this->admin();

        $this->actingAs($admin, 'dosen')
            ->put(route('dosen.prodi.mahasiswa.password', $mhs->mahasiswa_id), [
                'password_baru' => 'pendek',
                'password_baru_confirmation' => 'pendek',
            ])
            ->assertSessionHasErrors('password_baru');

        $this->actingAs($admin, 'dosen')
            ->put(route('dosen.prodi.mahasiswa.password', $mhs->mahasiswa_id), [
                'password_baru' => 'PanjangSekali1',
                'password_baru_confirmation' => 'BedaSekali1',
            ])
            ->assertSessionHasErrors('password_baru');

        $this->assertTrue(Hash::check('password123', $mhs->fresh()->password));
    }

    // ===== Hapus akun =====

    public function test_hapus_akun_menghapus_semua_data_dan_mengembalikan_kuota(): void
    {
        $dosenA = $this->dosen('AAA');
        $dosenB = $this->dosen('BBB');
        $dosenC = $this->dosen('CCC');
        // Topik A: mhs diterima (memakai kuota bimbingan + reservasi)
        $topikA = $this->topik($dosenA, ['limit_applied' => 1, 'reservasi_applied' => 2]);
        // Topik B: mhs masih menunggu review (memakai reservasi saja)
        $topikB = $this->topik($dosenB, ['limit_applied' => 0, 'reservasi_applied' => 1]);
        // Topik C: mhs pernah ditolak (slotnya sudah dilepas sebelumnya)
        $topikC = $this->topik($dosenC, ['limit_applied' => 1, 'reservasi_applied' => 1]);

        $mhs = $this->mahasiswa('2100001', ['visual_path' => 'profil-mahasiswa/budi.jpg']);
        Storage::disk('public')->put('profil-mahasiswa/budi.jpg', 'x');
        $lain = $this->mahasiswa('2100002');

        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikA->topik_id, 'status' => 'APPROVED']);
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikB->topik_id, 'status' => 'APPLIED']);
        Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topikC->topik_id, 'status' => 'REJECTED']);
        $appLain = Application::create(['mahasiswa_id' => $lain->mahasiswa_id, 'topik_id' => $topikA->topik_id, 'status' => 'APPLIED']);

        $project = Project::create([
            'mahasiswa_id' => $mhs->mahasiswa_id,
            'tipe_proyek' => 'Perancangan',
            'nama_proyek' => 'Proyek Budi',
            'narasi' => 'Narasi',
        ]);
        $foto = Project::FOLDER_FOTO . '/budi-1.jpg';
        Storage::disk('public')->put($foto, 'x');
        $project->photos()->create(['path' => $foto, 'urutan' => 0]);

        $projectLain = Project::create([
            'mahasiswa_id' => $lain->mahasiswa_id,
            'tipe_proyek' => 'Analisa',
            'nama_proyek' => 'Proyek Lain',
            'narasi' => 'Narasi',
        ]);

        $this->actingAs($this->admin(), 'dosen')
            ->delete(route('dosen.prodi.mahasiswa.destroy', $mhs->mahasiswa_id))
            ->assertRedirect(route('dosen.prodi.mahasiswa.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('mahasiswa', ['mahasiswa_id' => $mhs->mahasiswa_id]);
        $this->assertDatabaseMissing('application', ['mahasiswa_id' => $mhs->mahasiswa_id]);
        $this->assertDatabaseMissing('project', ['project_id' => $project->project_id]);
        $this->assertDatabaseMissing('project_photos', ['project_id' => $project->project_id]);
        Storage::disk('public')->assertMissing($foto);
        Storage::disk('public')->assertMissing('profil-mahasiswa/budi.jpg');

        // Kuota dikembalikan sesuai status pengajuan
        $this->assertSame(0, $topikA->fresh()->limit_applied);
        $this->assertSame(1, $topikA->fresh()->reservasi_applied);
        $this->assertSame(0, $topikB->fresh()->reservasi_applied);
        $this->assertSame(1, $topikC->fresh()->limit_applied);
        $this->assertSame(1, $topikC->fresh()->reservasi_applied);

        // Data mahasiswa lain tidak tersentuh
        $this->assertDatabaseHas('mahasiswa', ['mahasiswa_id' => $lain->mahasiswa_id]);
        $this->assertDatabaseHas('application', ['application_id' => $appLain->application_id]);
        $this->assertDatabaseHas('project', ['project_id' => $projectLain->project_id]);
    }

    public function test_akun_yang_dihapus_tidak_bisa_login_lagi(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->actingAs($this->admin(), 'dosen')
            ->delete(route('dosen.prodi.mahasiswa.destroy', $mhs->mahasiswa_id));

        auth('dosen')->logout();
        $this->post('/login', ['role_type' => 'mahasiswa', 'username' => $mhs->username, 'password' => 'password123'])
            ->assertSessionHasErrors();
        $this->assertGuest('mahasiswa');
    }

    // ===== Mahasiswa ganti password sendiri =====

    public function test_mahasiswa_bisa_ganti_password_sendiri(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->actingAs($mhs, 'mahasiswa')
            ->get(route('mahasiswa.profile.index'))
            ->assertOk()
            ->assertSee(route('mahasiswa.profile.password'), false);

        $this->actingAs($mhs, 'mahasiswa')
            ->put(route('mahasiswa.profile.password'), [
                'password_lama' => 'password123',
                'password' => 'PasswordBaru1',
                'password_confirmation' => 'PasswordBaru1',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('PasswordBaru1', $mhs->fresh()->password));
    }

    public function test_ganti_password_mahasiswa_ditolak_jika_password_lama_salah(): void
    {
        $mhs = $this->mahasiswa('2100001');

        $this->actingAs($mhs, 'mahasiswa')
            ->put(route('mahasiswa.profile.password'), [
                'password_lama' => 'salah-total',
                'password' => 'PasswordBaru1',
                'password_confirmation' => 'PasswordBaru1',
            ])
            ->assertSessionHasErrors('password_lama');

        $this->actingAs($mhs, 'mahasiswa')
            ->put(route('mahasiswa.profile.password'), [
                'password_lama' => 'password123',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password123', $mhs->fresh()->password));
    }
}
