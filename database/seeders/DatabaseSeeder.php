<?php

namespace Database\Seeders;

use App\Models\InventarisItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Lab',
                'email' => 'admin@inventaris.ac.id',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'Staf Inventaris',
                'email' => 'staff@inventaris.ac.id',
                'role' => 'staff',
                'password' => Hash::make('staff123'),
            ]
        );

        $items = [
            [
                'kode' => 'INV-LAB-001',
                'nama' => 'PC Desktop Workstation Core i7',
                'kategori' => 'Perangkat Keras',
                'supplier' => 'PT Nusantara Komputer',
                'kondisi' => 'Baik',
                'stok' => 20,
                'harga' => 12500000,
                'deskripsi' => 'Unit PC praktikum pemrograman dan jaringan.',
            ],
            [
                'kode' => 'INV-LAB-002',
                'nama' => 'Monitor LED 24 Inch Full HD',
                'kategori' => 'Perangkat Keras',
                'supplier' => 'PT Nusantara Komputer',
                'kondisi' => 'Baik',
                'stok' => 20,
                'harga' => 2100000,
                'deskripsi' => 'Monitor IPS 24 inci untuk meja praktikum.',
            ],
            [
                'kode' => 'INV-LAB-003',
                'nama' => 'Switch Cisco Catalyst 24-Port',
                'kategori' => 'Jaringan',
                'supplier' => 'CV Jaringan Mandiri',
                'kondisi' => 'Baik',
                'stok' => 2,
                'harga' => 5400000,
                'deskripsi' => 'Switch manageable rak utama lab jaringan.',
            ],
            [
                'kode' => 'INV-LAB-004',
                'nama' => 'Router Mikrotik RB4011',
                'kategori' => 'Jaringan',
                'supplier' => 'CV Jaringan Mandiri',
                'kondisi' => 'Perlu Perbaikan',
                'stok' => 3,
                'harga' => 3200000,
                'deskripsi' => 'Port ether5 perlu pengecekan ulang.',
            ],
            [
                'kode' => 'INV-LAB-005',
                'nama' => 'Proyektor Epson XGA 3600 Lumens',
                'kategori' => 'Perangkat Keras',
                'supplier' => 'PT Media Edukasi',
                'kondisi' => 'Perlu Perbaikan',
                'stok' => 2,
                'harga' => 6500000,
                'deskripsi' => 'Lampu proyektor sudah mulai redup.',
            ],
            [
                'kode' => 'INV-LAB-006',
                'nama' => 'Keyboard & Mouse Logitech Combo',
                'kategori' => 'Aksesoris',
                'supplier' => 'Toko Jaya Abadi',
                'kondisi' => 'Baik',
                'stok' => 25,
                'harga' => 350000,
                'deskripsi' => 'Paket keyboard dan mouse USB.',
            ],
            [
                'kode' => 'INV-LAB-007',
                'nama' => 'UPS APC 1200VA',
                'kategori' => 'Aksesoris',
                'supplier' => 'PT Daya Prima',
                'kondisi' => 'Rusak',
                'stok' => 4,
                'harga' => 1850000,
                'deskripsi' => 'Baterai perlu penggantian.',
            ],
            [
                'kode' => 'INV-LAB-008',
                'nama' => 'Access Point Ubiquiti UniFi 6',
                'kategori' => 'Jaringan',
                'supplier' => 'CV Jaringan Mandiri',
                'kondisi' => 'Baik',
                'stok' => 5,
                'harga' => 2450000,
                'deskripsi' => 'Access point Wi-Fi 6 area laboratorium.',
            ],
        ];

        foreach ($items as $item) {
            InventarisItem::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
