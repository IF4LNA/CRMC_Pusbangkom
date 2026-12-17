<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Uji halaman Bantuan & FAQ.
 *
 * Halaman ini terbuka untuk semua pengguna yang sudah masuk (admin maupun
 * pegawai, termasuk yang belum punya penugasan bidang), tetapi tidak boleh
 * dibuka pengunjung tanpa login.
 */
class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_tanpa_login_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/faq')->assertRedirect(route('login'));
    }

    public function test_pegawai_dapat_membuka_faq_tanpa_penugasan_bidang(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'nip' => Str::random(12),
            'jabatan' => 'Staf',
        ]);

        $res = $this->actingAs($pegawai)->get('/faq');

        $res->assertOk();
        $res->assertSee('Bantuan &amp; FAQ', false);
        $res->assertSee('Bagaimana cara masuk ke aplikasi?');
        $res->assertSee('Format dan ukuran berkas apa yang diperbolehkan?');
    }

    public function test_menu_faq_muncul_setelah_masuk(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'nip' => Str::random(12),
            'jabatan' => 'Staf',
        ]);

        $this->actingAs($pegawai)
            ->get('/faq')
            ->assertOk()
            ->assertSee('href="'.route('faq.index').'"', false)
            ->assertSee('FAQ');
    }
}
