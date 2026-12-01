<?php

namespace Tests\Feature;

use App\Models\InventarisItem;
use App\Models\TcgAttribute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_utama_menampilkan_halaman_default_laravel(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Laravel');
        $response->assertSee("Let's get started", false);
    }

    public function test_tugas_contoh_halaman_filter_pdf_dan_excel(): void
    {
        $all = $this->get('/laporan');
        $all->assertStatus(200);
        $all->assertSee('TRX-001');
        $all->assertSee('2.600.000');

        $filtered = $this->get('/laporan?kategori=Pengeluaran');
        $filtered->assertStatus(200);
        $filtered->assertDontSee('TRX-001');
        $filtered->assertSee('TRX-002');

        $pdf = $this->get('/laporan/pdf?mode=download');
        $pdf->assertStatus(200);
        $pdf->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());

        $csv = $this->get('/laporan/excel?kategori=Pemasukan');
        $csv->assertStatus(200);
        $content = $csv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('TRX-001', $content);
        $this->assertStringContainsString('TOTAL PEMASUKAN', $content);
    }

    public function test_tugas_mandiri_butuh_login_dan_bisa_login_admin(): void
    {
        $this->get('/inventaris/admin')->assertRedirect('/inventaris/login');
        $this->get('/inventaris/login')->assertStatus(200)->assertSee('Login Admin Inventaris');

        $response = $this->post('/inventaris/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/inventaris/admin');
        $this->assertAuthenticated();
    }

    public function test_tugas_mandiri_admin_dashboard_dan_crud_inventaris(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/inventaris/admin')->assertStatus(200)->assertSee('Dashboard');
        $this->get('/inventaris/admin/stok')->assertStatus(200)->assertSee('RA02-EN001');

        // Tambah produk TCG baru
        $this->post('/inventaris/admin/stok', [
            'kode' => 'RA01-EN099',
            'nama' => 'Effect Veiler',
            'kategori' => 'Singles',
            'set_booster' => 'Rarity Collection 2',
            'rarity' => 'Ultra Rare',
            'tipe_kartu' => 'Monster',
            'supplier' => 'Kolektor Lokal',
            'kondisi' => 'Near Mint',
            'stok' => 5,
            'harga' => 75000,
            'deskripsi' => 'Handtrap Level 1 Light Spellcaster',
        ])->assertRedirect('/inventaris/admin/stok');

        $this->assertDatabaseHas('inventaris_items', ['kode' => 'RA01-EN099', 'stok' => 5]);

        // Update produk
        $item = InventarisItem::where('kode', 'RA01-EN099')->first();
        $this->put('/inventaris/admin/stok/' . $item->id, [
            'kondisi' => 'Lightly Played',
            'stok' => 3,
            'harga' => 65000,
        ])->assertRedirect('/inventaris/admin/stok');

        $this->assertDatabaseHas('inventaris_items', ['id' => $item->id, 'stok' => 3, 'kondisi' => 'Lightly Played']);

        // Hapus produk
        $this->delete('/inventaris/admin/stok/' . $item->id)
            ->assertRedirect('/inventaris/admin/stok');
        $this->assertDatabaseMissing('inventaris_items', ['id' => $item->id]);
    }

    public function test_tugas_mandiri_laporan_filter_pdf_dan_excel(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/inventaris/admin/laporan?kategori=Sealed%20Box&kondisi=Brand%20New%20Sealed')
            ->assertStatus(200)
            ->assertSee('BOX-RC02')
            ->assertDontSee('RA02-EN001');

        $pdf = $this->get('/inventaris/admin/laporan/pdf?mode=download');
        $pdf->assertStatus(200);
        $pdf->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());

        $csv = $this->get('/inventaris/admin/laporan/excel?kondisi=Near%20Mint');
        $csv->assertStatus(200);
        $content = $csv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('RA02-EN001', $content);
        $this->assertStringContainsString('TOTAL NILAI ASET STOK (Rp)', $content);
    }

    public function test_modul_16_detail_normal_exception_dan_404(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Positive Test: Detail kartu valid (3 * 450.000 = 1.350.000)
        $this->get('/inventaris/admin/stok/RA02-EN001')
            ->assertStatus(200)
            ->assertSee('Blue-Eyes White Dragon')
            ->assertSee('1.350.000');

        // 2. Exception Test: Stok bernilai 0 tertangkap try-catch tanpa crash
        InventarisItem::create([
            'kode' => 'RA02-NOL01',
            'nama' => 'Dark Ruler No More',
            'kategori' => 'Singles',
            'kondisi' => 'Near Mint',
            'stok' => 0,
            'harga' => 90000,
        ]);

        $this->get('/inventaris/admin/stok/RA02-NOL01')
            ->assertStatus(200)
            ->assertSee('bernilai 0');

        // 3. Negative Test: Kode tidak terdaftar mengembalikan 404 kustom
        $this->get('/inventaris/admin/stok/KODE-PALSU-999')
            ->assertStatus(404)
            ->assertSee('tidak ditemukan');
    }

    public function test_tugas_mandiri_kelola_kategori_set_dan_rarity(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/inventaris/admin/atribut')
            ->assertStatus(200)
            ->assertSee('Kategori Produk')
            ->assertSee('Quarter Century Secret Rare');

        // Tambah kategori & rarity baru
        $this->post('/inventaris/admin/atribut', [
            'type' => 'kategori',
            'name' => 'Playmat',
        ])->assertRedirect('/inventaris/admin/atribut');

        $this->post('/inventaris/admin/atribut', [
            'type' => 'rarity',
            'name' => 'Prismatic Secret Rare',
        ])->assertRedirect('/inventaris/admin/atribut');

        $this->assertDatabaseHas('tcg_attributes', ['type' => 'kategori', 'name' => 'Playmat']);
        $this->assertDatabaseHas('tcg_attributes', ['type' => 'rarity', 'name' => 'Prismatic Secret Rare']);

        // Pastikan muncul di dropdown Produk & Stok dan Filter Laporan
        $this->get('/inventaris/admin/stok')->assertSee('Playmat')->assertSee('Prismatic Secret Rare');
        $this->get('/inventaris/admin/laporan')->assertSee('Playmat');

        // Hapus kategori baru
        $attr = TcgAttribute::where('name', 'Playmat')->first();
        $this->delete('/inventaris/admin/atribut/' . $attr->id)
            ->assertRedirect('/inventaris/admin/atribut');
        $this->assertDatabaseMissing('tcg_attributes', ['id' => $attr->id]);
    }
}
