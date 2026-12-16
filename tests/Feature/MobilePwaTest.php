<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Tes tampilan mobile (navigasi bawah) & PWA (manifest, service worker, redirect start_url)
class MobilePwaTest extends TestCase
{
    use RefreshDatabase;

    private function dosen(string $isAdmin = 'NO'): Dosen
    {
        return Dosen::create([
            'username' => 'dosen_pwa',
            'email' => 'dosen.pwa@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen PWA',
            'kode' => 'PWA',
            'program_studi' => 'S1 Kriya',
            'is_admin' => $isAdmin,
        ]);
    }

    private function mahasiswa(): Mahasiswa
    {
        return Mahasiswa::create([
            'username' => 'mhs_pwa',
            'email' => 'mhs.pwa@student.campus.ac.id',
            'password' => 'password123',
            'nama' => 'Mahasiswa PWA',
            'nim' => '2100999',
            'program_studi' => 'S1 Kriya',
            'kelas' => 'KR-44-01',
            'angkatan' => '2021',
        ]);
    }

    public function test_manifest_valid_dan_ikon_tersedia(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);

        $this->assertIsArray($manifest, 'manifest.json harus JSON yang valid');
        $this->assertSame('Pra-TA Kriya', $manifest['short_name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertNotEmpty($manifest['start_url']);

        $ukuran = [];
        foreach ($manifest['icons'] as $icon) {
            $path = public_path($icon['src']);
            $this->assertFileExists($path);
            [$w, $h] = getimagesize($path);
            $this->assertSame($icon['sizes'], "{$w}x{$h}", "Ukuran {$icon['src']} tidak sesuai manifest");
            $ukuran[] = $icon['sizes'] . ':' . ($icon['purpose'] ?? 'any');
        }

        $this->assertContains('192x192:any', $ukuran);
        $this->assertContains('512x512:any', $ukuran);
        $this->assertContains('512x512:maskable', $ukuran);
        $this->assertFileExists(public_path('icons/apple-touch-icon.png'));
    }

    public function test_service_worker_dan_halaman_offline_ada(): void
    {
        $sw = file_get_contents(public_path('sw.js'));

        $this->assertStringContainsString('offline.html', $sw);
        // Service worker tidak boleh menyentuh request selain GET (form, upload, hapus)
        $this->assertStringContainsString("request.method !== 'GET'", $sw);
        $this->assertFileExists(public_path('offline.html'));
    }

    public function test_halaman_login_memuat_manifest_dan_service_worker(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('manifest.json', false)
            ->assertSee('sw.js', false)
            ->assertSee('apple-touch-icon', false)
            ->assertSee('data-pwa-install', false);
    }

    public function test_tamu_diarahkan_ke_login_dari_halaman_awal(): void
    {
        $this->get('/?source=pwa')->assertRedirect(route('login'));
    }

    public function test_mahasiswa_login_dibuka_dari_ikon_langsung_ke_dashboard(): void
    {
        $mhs = $this->mahasiswa();

        $this->actingAs($mhs, 'mahasiswa')->get('/?source=pwa')->assertRedirect(route('mahasiswa.dashboard'));
        $this->actingAs($mhs, 'mahasiswa')->get('/login')->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_dosen_login_dibuka_dari_ikon_langsung_ke_dashboard(): void
    {
        $dosen = $this->dosen();

        $this->actingAs($dosen, 'dosen')->get('/?source=pwa')->assertRedirect(route('dosen.dashboard'));
        $this->actingAs($dosen, 'dosen')->get('/login')->assertRedirect(route('dosen.dashboard'));
    }

    public function test_layout_mahasiswa_punya_navigasi_bawah_dan_meta_pwa(): void
    {
        $this->actingAs($this->mahasiswa(), 'mahasiswa')
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('class="bottom-nav"', false)
            ->assertSee(route('mahasiswa.project.index'), false)
            ->assertSee(route('mahasiswa.application.status'), false)
            ->assertSee('id="sidebarBackdrop"', false)
            ->assertSee('manifest.json', false)
            ->assertSee('viewport-fit=cover', false);
    }

    public function test_layout_dosen_punya_navigasi_bawah_dan_meta_pwa(): void
    {
        $this->actingAs($this->dosen(), 'dosen')
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('class="bottom-nav"', false)
            ->assertSee(route('dosen.review.index'), false)
            ->assertSee(route('dosen.bimbingan.index'), false)
            ->assertSee('id="sidebarBackdrop"', false)
            ->assertSee('manifest.json', false);
    }
}
