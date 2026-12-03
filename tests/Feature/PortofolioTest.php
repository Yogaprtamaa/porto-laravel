<?php

namespace Tests\Feature;

use App\Models\Portofolio;
use Database\Seeders\PortofolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortofolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_displays_seeded_profile_and_navigation_links(): void
    {
        $this->seed(PortofolioSeeder::class);

        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('Yoga Pratama')
            ->assertSee('125103056')
            ->assertSee('HTML')
            ->assertSee('Baca Substack')
            ->assertSee('Universitas Paramadina')
            ->assertSee('SMA Triguna Utama')
            ->assertSee('MTs Wathoniah Islamiyah')
            ->assertSee(route('proyek'))
            ->assertSee(route('kontak'));
    }

    public function test_proyek_lists_all_projects_and_supports_search_filter(): void
    {
        $this->seed(PortofolioSeeder::class);

        $this->get(route('proyek'))
            ->assertOk()
            ->assertSee('1. Halaman Portofolio')
            ->assertSee('2. Halaman Biodata')
            ->assertSee('3. Rust Anchor Smart Contract');

        $this->get(route('proyek', ['q' => 'Solana']))
            ->assertOk()
            ->assertSee('3. Rust Anchor Smart Contract')
            ->assertDontSee('1. Halaman Portofolio')
            ->assertSee('untuk kata kunci');

        $this->get(route('proyek', ['q' => 'tidak-ada-sama-sekali']))
            ->assertOk()
            ->assertSee('Proyek tidak ditemukan.');
    }

    public function test_proyek_converts_legacy_index_php_anchor_link(): void
    {
        Portofolio::create([
            'judul' => 'Legacy Biodata',
            'deskripsi' => 'Project link lama',
            'gambar' => 'assets/image copy.png',
            'tags' => 'PHP',
            'link' => 'index.php#tentang',
            'label_link' => 'Lihat biodata',
            'gaya_link' => 'outline',
            'urutan' => 1,
        ]);

        $this->get(route('proyek'))
            ->assertOk()
            ->assertSee(route('beranda').'#tentang')
            ->assertDontSee('href="index.php#tentang"', false);
    }

    public function test_kontak_page_displays_contact_info_and_form(): void
    {
        $this->seed(PortofolioSeeder::class);

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('Hubungi Saya')
            ->assertSee('prtmyog17@gmail.com')
            ->assertSee('Yogaprtamaa')
            ->assertSee(route('kontak.store'));
    }

    public function test_kontak_form_validates_required_fields_and_email_format(): void
    {
        $response = $this->from(route('kontak'))->post(route('kontak.store'), [
            'nama' => '',
            'email' => 'bukan-email',
            'pesan' => '',
        ]);

        $response->assertRedirect(route('kontak'))
            ->assertSessionHasErrors([
                'nama' => 'Nama wajib diisi.',
                'email' => 'Format email tidak valid.',
                'pesan' => 'Pesan wajib diisi.',
            ]);

        $this->followingRedirects()
            ->from(route('kontak'))
            ->post(route('kontak.store'), [
                'nama' => '',
                'email' => 'bukan-email',
                'pesan' => '',
            ])
            ->assertOk()
            ->assertSee('Data belum valid:')
            ->assertSee('Nama wajib diisi.')
            ->assertSee('Format email tidak valid.')
            ->assertSee('Pesan wajib diisi.');
    }

    public function test_kontak_form_stores_message_and_shows_success_alert(): void
    {
        $response = $this->post(route('kontak.store'), [
            'nama' => 'Andi',
            'email' => 'andi@contoh.com',
            'pesan' => 'Halo, ingin diskusi proyek.',
        ]);

        $response->assertRedirect(route('kontak'))
            ->assertSessionHas('status', 'sukses');

        $this->assertDatabaseHas('tbl_kontak', [
            'nama' => 'Andi',
            'email' => 'andi@contoh.com',
            'pesan' => 'Halo, ingin diskusi proyek.',
        ]);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Pesan berhasil dikirim dan tersimpan di tabel tbl_kontak.');
    }
}
