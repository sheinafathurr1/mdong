<?php

namespace Tests\Feature;

use App\Models\Dosen;
use Database\Seeders\DosenKtfSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class DosenKtfSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_17_dosen_yang_bisa_login(): void
    {
        $this->seed(DosenKtfSeeder::class);

        $this->assertSame(17, Dosen::count());
        $this->assertSame(17, Dosen::distinct()->count('kode'));

        $ara = Dosen::where('username', 'ara')->firstOrFail();
        $this->assertSame('Dr. Arini Arumsari, S.Ds., M.Ds.', $ara->nama);
        $this->assertSame('ARA', $ara->kode);
        $this->assertSame('NO', $ara->is_admin);

        foreach (Dosen::pluck('username') as $username) {
            $this->assertTrue(Auth::guard('dosen')->validate(['username' => $username, 'password' => 'password']), $username);
        }

        // Login lewat form
        $this->post('/login', ['username' => 'swp', 'password' => 'password', 'role_type' => 'dosen'])
            ->assertRedirect(route('dosen.dashboard'));
    }

    public function test_seeder_dijalankan_ulang_tidak_menimpa_password_yang_sudah_diganti(): void
    {
        $this->seed(DosenKtfSeeder::class);

        $ara = Dosen::where('username', 'ara')->firstOrFail();
        $ara->password = 'passwordBaruAra';
        $ara->email = 'arini@contoh.ac.id';
        $ara->save();

        $this->seed(DosenKtfSeeder::class);

        $this->assertSame(17, Dosen::count());
        $this->assertSame('arini@contoh.ac.id', $ara->fresh()->email);
        $this->assertTrue(Auth::guard('dosen')->validate(['username' => 'ara', 'password' => 'passwordBaruAra']));
    }
}
