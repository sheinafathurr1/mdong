<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrasiMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nama' => '  Siti   Nurhaliza ',
            'nim' => '1605221001',
            'angkatan' => (string) (now()->year - 2),
            'kelas' => 'kr-46-01',
            'no_tlp' => '0812-3456-7890',
            'email' => 'Siti.N@Student.Telkomuniversity.ac.id',
            'username' => 'Siti_1605',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'pernyataan' => '1',
            'website' => '',
        ], $ubah);
    }

    private function mahasiswaLama(): Mahasiswa
    {
        return Mahasiswa::create([
            'username' => 'mhs_lama',
            'email' => 'lama@student.telkomuniversity.ac.id',
            'password' => 'password123',
            'nama' => 'Mahasiswa Lama',
            'nim' => '1605221999',
            'program_studi' => 'S1 Kriya',
            'kelas' => 'KR-46-02',
            'angkatan' => '2022',
        ]);
    }

    public function test_halaman_registrasi_tampil_dan_ada_link_di_login(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar Akun Mahasiswa')
            ->assertSee('name="nim"', false)
            ->assertSee('S1 Kriya');

        $this->get('/login')->assertOk()->assertSee(route('register'), false);
    }

    public function test_registrasi_berhasil_membuat_akun_dan_langsung_login(): void
    {
        $this->post('/register', $this->dataValid())
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('success');

        $mhs = Mahasiswa::where('nim', '1605221001')->firstOrFail();

        // Input dirapikan
        $this->assertSame('Siti Nurhaliza', $mhs->nama);
        $this->assertSame('siti_1605', $mhs->username);
        $this->assertSame('siti.n@student.telkomuniversity.ac.id', $mhs->email);
        $this->assertSame('KR-46-01', $mhs->kelas);
        $this->assertSame('081234567890', $mhs->no_tlp);
        $this->assertSame('S1 Kriya', $mhs->program_studi);
        $this->assertSame((string) (now()->year - 2), (string) $mhs->angkatan);

        // Password di-hash, bukan teks polos
        $this->assertNotSame('rahasia123', $mhs->password);
        $this->assertTrue(Hash::check('rahasia123', $mhs->password));

        $this->assertAuthenticatedAs($mhs, 'mahasiswa');
        $this->get(route('mahasiswa.dashboard'))->assertOk()->assertSee('Akun berhasil dibuat');
    }

    public function test_akun_hasil_registrasi_bisa_login_lewat_form(): void
    {
        $this->post('/register', $this->dataValid());
        $this->post('/logout');
        $this->assertGuest('mahasiswa');

        $this->post('/login', ['username' => 'siti_1605', 'password' => 'rahasia123', 'role_type' => 'mahasiswa'])
            ->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_nim_email_username_tidak_boleh_duplikat(): void
    {
        $this->mahasiswaLama();

        $this->from('/register')->post('/register', $this->dataValid([
            'nim' => '1605221999',
            'email' => 'LAMA@student.telkomuniversity.ac.id',
            'username' => 'MHS_LAMA',
        ]))
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['nim', 'email', 'username']);

        $this->assertSame(1, Mahasiswa::count());
        $this->assertGuest('mahasiswa');
    }

    public function test_validasi_format_dan_password_tidak_dikembalikan_ke_form(): void
    {
        $this->from('/register')->post('/register', $this->dataValid([
            'nim' => '16A5',
            'no_tlp' => '12345',
            'kelas' => 'KR/46',
            'username' => 'ada spasi',
            'email' => 'bukan-email',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
            'pernyataan' => null,
            'angkatan' => '1990',
        ]))
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['nim', 'no_tlp', 'kelas', 'username', 'email', 'password', 'pernyataan', 'angkatan'])
            ->assertSessionHasInput('nama')
            ->assertSessionMissing('_old_input.password');

        $this->assertSame(0, Mahasiswa::count());
    }

    public function test_honeypot_terisi_ditolak(): void
    {
        $this->from('/register')->post('/register', $this->dataValid(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, Mahasiswa::count());
    }

    public function test_registrasi_bisa_ditutup_lewat_config(): void
    {
        config(['prata.registrasi_mahasiswa' => false]);

        $this->get('/register')->assertOk()->assertSee('Pendaftaran sedang ditutup')->assertDontSee('name="nim"', false);
        $this->get('/login')->assertOk()->assertDontSee(route('register'), false);

        $this->post('/register', $this->dataValid())->assertRedirect(route('register'));
        $this->assertSame(0, Mahasiswa::count());
    }

    public function test_pengguna_yang_sudah_login_tidak_bisa_buka_halaman_registrasi(): void
    {
        $this->actingAs($this->mahasiswaLama(), 'mahasiswa')
            ->get('/register')->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_dosen_login_diarahkan_ke_dashboard_dosen(): void
    {
        $dosen = Dosen::create([
            'username' => 'dosen_reg',
            'email' => 'dosen.reg@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen Reg',
            'kode' => 'DRG',
            'program_studi' => 'S1 Kriya',
            'is_admin' => 'NO',
        ]);

        $this->actingAs($dosen, 'dosen')->get('/register')->assertRedirect(route('dosen.dashboard'));
    }

    public function test_percobaan_berulang_untuk_nim_sama_dibatasi(): void
    {
        $this->mahasiswaLama();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/register', $this->dataValid(['nim' => '1605221999']))->assertStatus(302);
        }

        $this->post('/register', $this->dataValid(['nim' => '1605221999']))->assertStatus(429);
    }
}
