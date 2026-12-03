<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Kontak;
use App\Models\Portofolio;
use App\Models\Ulasan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudAndUlasanTest extends TestCase
{
    use RefreshDatabase;

    public function test_proyek_can_filter_by_category_and_show_detail_via_route_model_binding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $web3 = Kategori::where('slug', 'blockchain-web3')->firstOrFail();

        $this->get(route('proyek', ['kategori' => $web3->id_kategori]))
            ->assertOk()
            ->assertSee('3. Rust Anchor Smart Contract')
            ->assertDontSee('1. Halaman Portofolio');

        $project = Portofolio::where('kategori_id', $web3->id_kategori)->firstOrFail();

        $this->get(route('proyek.show', $project))
            ->assertOk()
            ->assertSee($project->judul)
            ->assertSee('Blockchain / Web3')
            ->assertSee('Ulasan Pengunjung');

        $this->get('/proyek/999999')->assertNotFound();
    }

    public function test_guest_can_submit_ulasan_and_invalid_rating_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = Portofolio::firstOrFail();

        $this->from(route('proyek.show', $project))
            ->post(route('proyek.ulasan.store', $project), [
                'nama_pengulas' => '',
                'rating' => 6,
                'komentar' => '',
            ])
            ->assertRedirect(route('proyek.show', $project))
            ->assertSessionHasErrors(['nama_pengulas', 'rating']);

        $response = $this->post(route('proyek.ulasan.store', $project), [
            'nama_pengulas' => 'Dina',
            'rating' => 4,
            'komentar' => null,
        ]);

        $response->assertRedirect(route('proyek.show', $project))
            ->assertSessionHas('status', 'Ulasan berhasil dikirim.');

        $this->assertDatabaseHas('tbl_ulasan', [
            'portofolio_id' => $project->id_portofolio,
            'nama_pengulas' => 'Dina',
            'rating' => 4,
            'komentar' => null,
        ]);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Dina')
            ->assertSee('(4/5)');
    }

    public function test_admin_routes_require_authentication_and_login_logout_flow_works(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.kategori.index'))->assertRedirect(route('login'));
        $this->get(route('admin.proyek.index'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => 'yoga@gmail.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.store'), [
            'email' => 'yoga@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.proyek.index'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel Admin');

        $this->post(route('logout'))->assertRedirect(route('beranda'));
        $this->assertGuest();
    }

    public function test_admin_can_crud_kategori_and_deleting_sets_project_category_null(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'yoga@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), ['nama' => 'Mobile App'])
            ->assertRedirect(route('admin.kategori.index'))
            ->assertSessionHas('success');

        $kategori = Kategori::where('slug', 'mobile-app')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.kategori.update', $kategori), ['nama' => 'Mobile Apps'])
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseHas('tbl_kategori', [
            'id_kategori' => $kategori->id_kategori,
            'nama' => 'Mobile Apps',
            'slug' => 'mobile-apps',
        ]);

        $project = Portofolio::factory()->create(['kategori_id' => $kategori->id_kategori]);

        $this->actingAs($admin)
            ->delete(route('admin.kategori.destroy', $kategori))
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseMissing('tbl_kategori', ['id_kategori' => $kategori->id_kategori]);
        $this->assertNull($project->fresh()->kategori_id);
    }

    public function test_admin_can_crud_proyek_and_deleting_cascades_ulasan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'yoga@gmail.com')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.proyek.store'), [
                'kategori_id' => $kategori->id_kategori,
                'judul' => 'Proyek Baru',
                'deskripsi' => 'Deskripsi proyek baru untuk pengujian.',
                'gambar' => 'assets/image.png',
                'tags' => 'Laravel,MVC',
                'link' => 'https://example.com',
                'label_link' => 'Lihat demo',
                'gaya_link' => 'primary',
                'urutan' => 4,
            ])
            ->assertRedirect(route('admin.proyek.index'))
            ->assertSessionHas('success');

        $project = Portofolio::where('judul', 'Proyek Baru')->firstOrFail();

        $ulasan = Ulasan::create([
            'portofolio_id' => $project->id_portofolio,
            'nama_pengulas' => 'Budi',
            'rating' => 5,
            'komentar' => 'Mantap!',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.proyek.update', $project), [
                'kategori_id' => $kategori->id_kategori,
                'judul' => 'Proyek Baru Revisi',
                'deskripsi' => 'Deskripsi revisi.',
                'gambar' => 'assets/image.png',
                'tags' => 'Laravel',
                'link' => 'https://example.com/v2',
                'label_link' => 'Buka',
                'gaya_link' => 'outline',
                'urutan' => 5,
            ])
            ->assertRedirect(route('admin.proyek.index'));

        $this->assertDatabaseHas('tbl_portofolio', [
            'id_portofolio' => $project->id_portofolio,
            'judul' => 'Proyek Baru Revisi',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.proyek.destroy', $project))
            ->assertRedirect(route('admin.proyek.index'));

        $this->assertDatabaseMissing('tbl_portofolio', ['id_portofolio' => $project->id_portofolio]);
        $this->assertDatabaseMissing('tbl_ulasan', ['id_ulasan' => $ulasan->id_ulasan]);
    }

    public function test_admin_can_view_and_delete_kontak_messages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'yoga@gmail.com')->firstOrFail();
        $pesan = Kontak::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.kontak.index'))
            ->assertOk()
            ->assertSee($pesan->nama);

        $this->actingAs($admin)
            ->delete(route('admin.kontak.destroy', $pesan))
            ->assertRedirect(route('admin.kontak.index'));

        $this->assertDatabaseMissing('tbl_kontak', ['id_kontak' => $pesan->id_kontak]);
    }
}
