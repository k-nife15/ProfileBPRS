<?php

namespace Tests\Feature;

use App\Models\NewsArticle;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tabungan')
            ->assertSee('Gadai Syariah Mitra iB')
            ->assertSee('Bank Mitra Syariah');
    }

    public function test_products_index_loads(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Tabungan')
            ->assertSee('Deposito iB Mudharabah')
            ->assertSee('Pembiayaan')
            ->assertSee('Gadai Syariah Mitra iB');
    }

    public function test_each_product_detail_page_loads(): void
    {
        foreach (array_keys(config('site.products')) as $slug) {
            $this->get("/produk/{$slug}")->assertOk();
        }
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/produk/tidak-ada')->assertNotFound();
    }

    public function test_news_index_loads(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Dokumentasi Video')
            ->assertSee('Sinergi Amal Usaha Muhammadiyah RSUM Ponorogo');
    }

    public function test_each_news_article_page_loads(): void
    {
        foreach (NewsArticle::pluck('slug') as $slug) {
            $this->get("/berita/{$slug}")->assertOk();
        }
    }

    public function test_unknown_news_returns_404(): void
    {
        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_profile_page_loads(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee('PT Daya Matahari Utama')
            ->assertSee('13 Desember 2016');
    }

    public function test_profile_subpages_load(): void
    {
        $this->get('/profil/visi-misi')->assertOk()->assertSee('Menebar Manfaat Sesuai Syariat');
        $this->get('/profil/penghargaan')->assertOk()->assertSee('Infobank');
        $this->get('/profil/struktur-organisasi')->assertOk()->assertSee('Struktur Organisasi');
        $this->get('/profil/laporan-keuangan')->assertOk()->assertSee('Laporan Publikasi Tahun 2026');
        $this->get('/profil/internship')->assertOk()->assertSee('Mitra Internship Development Program');
    }

    public function test_gallery_page_loads(): void
    {
        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Galeri Kegiatan')
            ->assertSee('Video Resmi');
    }

    public function test_contact_page_loads_and_stores_message(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Hubungi Kami')
            ->assertSee('Kirim Pesan');

        $this->post('/kontak', [
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'address' => 'Ponorogo',
            'subject' => 'Tanya Tabungan Mitra iB',
            'message' => 'Mohon informasi persyaratan pembukaan rekening.',
        ])
            ->assertRedirect('/kontak')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'ahmad@example.com',
            'subject' => 'Tanya Tabungan Mitra iB',
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->post('/kontak', [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/pesan')->assertRedirect('/admin/login');
        $this->get('/admin/berita')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_manage_news(): void
    {
        $admin = User::where('email', 'admin@mitrasyariahbank.local')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan');

        $this->actingAs($admin)
            ->post('/admin/berita', [
                'title' => 'Pengumuman Layanan Baru 2026',
                'date_label' => '21 Desember 2026',
                'excerpt' => 'Ringkasan pengumuman layanan baru.',
                'body' => "Paragraf pertama.\n\nParagraf kedua.",
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/berita');

        $this->assertDatabaseHas('news_articles', [
            'title' => 'Pengumuman Layanan Baru 2026',
            'is_published' => 1,
        ]);

        $this->get('/berita/pengumuman-layanan-baru-2026')
            ->assertOk()
            ->assertSee('Pengumuman Layanan Baru 2026')
            ->assertSee('Paragraf kedua.');
    }
}
