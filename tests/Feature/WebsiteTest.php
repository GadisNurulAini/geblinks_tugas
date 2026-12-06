<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ProductSeeder::class);
    }

    public function test_beranda_hanya_menampilkan_5_produk(): void
    {
        $this->assertSame(10, Product::count());

        $this->get('/')
            ->assertOk()
            ->assertSee('Jepit Rambut Pita')
            ->assertSee('Anting Bulat Pastel')
            ->assertDontSee('Scrunchie Satin')
            ->assertSee('6285892843259');
    }

    public function test_halaman_produk_ada_2_halaman(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Jepit Rambut Pita')
            ->assertDontSee('Scrunchie Satin')
            ->assertSee('Selanjutnya');

        $this->get('/produk?page=2')
            ->assertOk()
            ->assertSee('Scrunchie Satin')
            ->assertSee('Tas Selempang Mini')
            ->assertDontSee('Jepit Rambut Pita');
    }

    public function test_halaman_tentang_tampil(): void
    {
        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Tentang Geblinks')
            ->assertSee('Cara memesan');
    }
}
