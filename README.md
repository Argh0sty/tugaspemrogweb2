# Sistem Informasi Inventaris Lab & Pelaporan Laravel

Proyek aplikasi web Laravel yang mencakup implementasi **Error Handling & Automated Testing (Pertemuan 16)**, **Pelaporan PDF & Excel/CSV (Pertemuan 17)**, serta **Pengelolaan Versi dengan Git & GitHub (Pertemuan 18)**.

## Identitas Pembuat
- **Nama:** Argo Satrio Bagaskoro (`Argh0sty`)
- **NIM:** *(Isi NIM kamu di sini)*
- **Program Studi:** Teknik Informatika

## Fitur Utama
1. **Tugas Contoh (`/laporan`)**
   - Laporan Kas & Transaksi Himpunan Mahasiswa
   - Filter kategori (`Semua`, `Pemasukan`, `Pengeluaran`)
   - Preview & Download PDF (`barryvdh/laravel-dompdf`), Export CSV (UTF-8 BOM), dan Cetak Langsung (`@media print`)
2. **Tugas Mandiri (`/inventaris`)**
   - Login Admin & Staff berbasis database MySQL (`users`)
   - Admin Panel: Dashboard ringkasan aset, CRUD Produk & Stok (`inventaris_items`), serta Detail Aset
   - Error Handling (`try-catch`, `Log::error`, `abort(404)`, serta halaman kustom `404.blade.php`)
   - Laporan Inventaris dengan filter Kategori & Kondisi, Export PDF resmi ber-kop surat, Export CSV (UTF-8 BOM), dan Cetak Langsung

## Cara Menjalankan Proyek
1. Clone repositori ini, lalu masuk ke folder proyek:
   ```bash
   composer install
   ```
2. Salin file `.env.example` menjadi `.env`, sesuaikan koneksi MySQL (`DB_DATABASE=pert17_inventaris`), lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
3. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
4. Akses di browser:
   - Halaman default Laravel: `http://127.0.0.1:8000`
   - Tugas Contoh: `http://127.0.0.1:8000/laporan`
   - Tugas Mandiri: `http://127.0.0.1:8000/inventaris` (Login demo: `admin` / `admin123` atau `staff` / `staff123`)
5. Jalankan Automated Testing:
   ```bash
   php artisan test
   ```
