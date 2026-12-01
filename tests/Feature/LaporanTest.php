<?php

namespace Tests\Feature;

use App\Models\InventarisItem;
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
        $this->get('/inventaris/admin/stok')->assertStatus(200)->assertSee('INV-LAB-001');

        // Tambah barang baru
        $this->post('/inventaris/admin/stok', [
            'kode' => 'INV-LAB-099',
            'nama' => 'Webcam Logitech C920',
            'kategori' => 'Aksesoris',
            'supplier' => 'Toko Jaya',
            'kondisi' => 'Baik',
            'stok' => 6,
            'harga' => 1100000,
            'deskripsi' => 'Webcam ruang lab',
        ])->assertRedirect('/inventaris/admin/stok');

        $this->assertDatabaseHas('inventaris_items', ['kode' => 'INV-LAB-099', 'stok' => 6]);

        // Update barang
        $item = InventarisItem::where('kode', 'INV-LAB-099')->first();
        $this->put('/inventaris/admin/stok/' . $item->id, [
            'kondisi' => 'Perlu Perbaikan',
            'stok' => 4,
            'harga' => 1100000,
        ])->assertRedirect('/inventaris/admin/stok');

        $this->assertDatabaseHas('inventaris_items', ['id' => $item->id, 'stok' => 4, 'kondisi' => 'Perlu Perbaikan']);

        // Hapus barang
        $this->delete('/inventaris/admin/stok/' . $item->id)
            ->assertRedirect('/inventaris/admin/stok');
        $this->assertDatabaseMissing('inventaris_items', ['id' => $item->id]);
    }

    public function test_tugas_mandiri_laporan_filter_pdf_dan_excel(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/inventaris/admin/laporan?kategori=Jaringan&kondisi=Baik')
            ->assertStatus(200)
            ->assertSee('INV-LAB-003')
            ->assertDontSee('INV-LAB-001');

        $pdf = $this->get('/inventaris/admin/laporan/pdf?mode=download');
        $pdf->assertStatus(200);
        $pdf->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());

        $csv = $this->get('/inventaris/admin/laporan/excel?kondisi=Baik');
        $csv->assertStatus(200);
        $content = $csv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('INV-LAB-001', $content);
        $this->assertStringContainsString('TOTAL NILAI ASET (Rp)', $content);
    }

    public function test_modul_16_detail_normal_exception_dan_404(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Positive Test: Detail barang valid
        $this->get('/inventaris/admin/stok/INV-LAB-001')
            ->assertStatus(200)
            ->assertSee('PC Desktop Workstation Core i7')
            ->assertSee('250.000.000');

        // 2. Exception Test: Stok bernilai 0 tertangkap try-catch tanpa crash
        InventarisItem::create([
            'kode' => 'INV-NOL-001',
            'nama' => 'Kabel LAN Habis',
            'kategori' => 'Jaringan',
            'kondisi' => 'Baik',
            'stok' => 0,
            'harga' => 50000,
        ]);

        $this->get('/inventaris/admin/stok/INV-NOL-001')
            ->assertStatus(200)
            ->assertSee('bernilai 0');

        // 3. Negative Test: Kode tidak terdaftar mengembalikan 404 kustom
        $this->get('/inventaris/admin/stok/KODE-PALSU-999')
            ->assertStatus(404)
            ->assertSee('tidak ditemukan');
    }
}
