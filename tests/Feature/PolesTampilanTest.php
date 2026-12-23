<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\TopikInterest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Poles tampilan (tanpa mengubah fitur): halaman error bertema, pratinjau tautan,
 * ilustrasi keadaan kosong, segel "DITERIMA", dan umpan balik tombol kirim.
 */
class PolesTampilanTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_404_memakai_tema_sihir_berbahasa_indonesia(): void
    {
        $this->get('/halaman-yang-tidak-pernah-ada')
            ->assertNotFound()
            ->assertSee('Halaman ini tidak ada di buku mantra')
            ->assertSee('Kembali ke beranda')
            ->assertSee('brand/sihir-kriya-putih.webp', false)
            ->assertDontSee('Not Found');
    }

    public function test_semua_halaman_error_bisa_dirender_tanpa_exception(): void
    {
        $harapan = [
            '403' => 'Pintu ini bukan untuk akunmu',
            '419' => 'Sesimu sudah kedaluwarsa',
            '429' => 'Terlalu banyak percobaan',
            '500' => 'Mantranya gagal dirapal',
            '503' => 'Buku mantra sedang dirapikan',
            '4xx' => 'Permintaan tidak bisa diproses',
            '5xx' => 'Server sedang bermasalah',
        ];

        foreach ($harapan as $kode => $judul) {
            $html = view('errors.' . $kode)->render();
            $this->assertStringContainsString($judul, $html, "errors.$kode");
            $this->assertStringContainsString('lang="id"', $html, "errors.$kode");
        }
    }

    public function test_sesi_kedaluwarsa_419_mengarahkan_ke_halaman_masuk(): void
    {
        $html = view('errors.419')->render();
        $this->assertStringContainsString(route('login'), $html);
    }

    public function test_halaman_masuk_punya_meta_pratinjau_tautan(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('brand/og-sihir-kriya.jpg', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);

        $gambar = public_path('brand/og-sihir-kriya.jpg');
        $this->assertFileExists($gambar);
        [$lebar, $tinggi] = getimagesize($gambar);
        $this->assertSame([1200, 630], [$lebar, $tinggi]);
        $this->assertLessThan(300 * 1024, filesize($gambar), 'Gambar pratinjau sebaiknya < 300 KB agar WhatsApp mau menampilkannya.');
    }

    public function test_layout_memuat_umpan_balik_tombol_kirim_dan_transisi_halaman(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('window.sihirTombolMemuat', false)
            ->assertSee('@view-transition { navigation: auto; }', false);
    }

    public function test_status_kosong_memakai_ilustrasi_dan_status_diterima_menampilkan_segel(): void
    {
        $periode = Periode::create([
            'nama_kode' => 'PRA TA GENAP 2026/2027',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);
        $dosen = Dosen::create([
            'username' => 'dosen_uji_segel',
            'email' => 'segel@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen Uji Segel',
            'kode' => 'SGL',
            'program_studi' => 'S1 Kriya',
            'is_admin' => 'NO',
        ]);
        $mhs = Mahasiswa::create([
            'username' => 'mhs_9990000000001',
            'email' => '9990000000001@student.campus.ac.id',
            'password' => 'password123',
            'nama' => 'Mahasiswa Uji Segel',
            'nim' => '9990000000001',
            'program_studi' => 'S1 Kriya',
            'kelas' => 'KR-48-01',
            'angkatan' => '2024',
        ]);

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.application.status'))
            ->assertOk()
            ->assertSee('Belum ada pengajuan')
            ->assertSee('class="ilustrasi-kosong"', false)
            ->assertDontSee('class="segel-diterima"', false);

        $topik = TopikInterest::create([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => $periode->periode_id,
            'nama_topik' => 'Wastra Uji Segel',
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 3,
            'limit_applied' => 1,
            'reservasi_applied' => 0,
        ]);
        $aplikasi = Application::create([
            'mahasiswa_id' => $mhs->mahasiswa_id,
            'topik_id' => $topik->topik_id,
            'status' => 'APPROVED',
            'tanggal_submit' => now()->subDay(),
            'tanggal_response' => now(),
        ]);

        $this->actingAs($mhs, 'mahasiswa')->get(route('mahasiswa.application.status'))
            ->assertOk()
            ->assertSee('class="segel-diterima"', false)
            ->assertSee('data-segel="segel-diterima-' . $aplikasi->getKey() . '"', false)
            ->assertSee('Diterima &amp; final', false);
    }

    public function test_halaman_tinjau_portofolio_menampilkan_tombol_link_portofolio_dari_profil(): void
    {
        $periode = Periode::create([
            'nama_kode' => 'PRA TA GENAP 2026/2027',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);
        $dosen = Dosen::create([
            'username' => 'dosen_uji_link',
            'email' => 'link@campus.ac.id',
            'password' => 'password123',
            'nama' => 'Dosen Uji Link',
            'kode' => 'LNK',
            'program_studi' => 'S1 Kriya',
            'is_admin' => 'NO',
        ]);
        $topik = TopikInterest::create([
            'dosen_id' => $dosen->dosen_id,
            'periode_id' => $periode->periode_id,
            'nama_topik' => 'Wastra Uji Link',
            'deskripsi' => '<p>Deskripsi</p>',
            'limit_bimbingan' => 3,
            'limit_applied' => 2,
            'reservasi_applied' => 0,
        ]);
        $buatPengaju = function (string $nim, ?string $link) use ($topik) {
            $mhs = Mahasiswa::create([
                'username' => 'mhs_' . $nim,
                'email' => $nim . '@student.campus.ac.id',
                'password' => 'password123',
                'nama' => 'Mahasiswa ' . $nim,
                'nim' => $nim,
                'program_studi' => 'S1 Kriya',
                'kelas' => 'KR-48-01',
                'angkatan' => '2024',
                'url_sosmed' => $link,
            ]);

            return Application::create(['mahasiswa_id' => $mhs->mahasiswa_id, 'topik_id' => $topik->topik_id, 'status' => 'APPLIED', 'tanggal_submit' => now()]);
        };

        $denganLink = $buatPengaju('9990000000011', 'https://www.behance.net/contoh-fiktif');
        $this->actingAs($dosen, 'dosen')->get(route('dosen.review.show', $denganLink->getKey()))
            ->assertOk()
            ->assertSee('Buka portofolio')
            ->assertSee('href="https://www.behance.net/contoh-fiktif"', false)
            ->assertSee('behance.net');

        $tanpaLink = $buatPengaju('9990000000012', null);
        $this->actingAs($dosen, 'dosen')->get(route('dosen.review.show', $tanpaLink->getKey()))
            ->assertOk()
            ->assertDontSee('Buka portofolio')
            ->assertSee('Mahasiswa belum menambahkan link di profilnya.');

        $skemaLain = $buatPengaju('9990000000013', 'ftp://contoh.test/berkas');
        $this->actingAs($dosen, 'dosen')->get(route('dosen.review.show', $skemaLain->getKey()))
            ->assertOk()
            ->assertDontSee('href="ftp://contoh.test/berkas"', false);
    }
}
