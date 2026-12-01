<?php

namespace Database\Seeders;

use App\Models\InventarisItem;
use App\Models\TcgAttribute;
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
                'name' => 'Arghost Admin',
                'email' => 'admin@arghost-tcg.id',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'Staff Gudang TCG',
                'email' => 'staff@arghost-tcg.id',
                'role' => 'staff',
                'password' => Hash::make('staff123'),
            ]
        );

        $items = [
            [
                'kode' => 'RA02-EN001',
                'nama' => 'Blue-Eyes White Dragon',
                'kategori' => 'Singles',
                'set_booster' => 'Rarity Collection 2',
                'rarity' => 'Quarter Century Secret Rare',
                'tipe_kartu' => 'Monster',
                'supplier' => 'Konami Official Dist.',
                'kondisi' => 'Near Mint',
                'stok' => 3,
                'harga' => 450000,
                'deskripsi' => 'Kartu ikonik Level 8 Light Dragon, kondisi mulus tanpa scratch.',
            ],
            [
                'kode' => 'RA02-EN014',
                'nama' => 'Dark Magician Girl',
                'kategori' => 'Singles',
                'set_booster' => 'Rarity Collection 2',
                'rarity' => 'Collector Rare',
                'tipe_kartu' => 'Monster',
                'supplier' => 'Konami Official Dist.',
                'kondisi' => 'Near Mint',
                'stok' => 4,
                'harga' => 320000,
                'deskripsi' => 'Artwork alternatif Rarity Collection 2.',
            ],
            [
                'kode' => 'CRBR-EN025',
                'nama' => 'Ash Blossom & Joyous Spring',
                'kategori' => 'Singles',
                'set_booster' => 'Chaos Origin AE',
                'rarity' => 'Secret Rare',
                'tipe_kartu' => 'Monster',
                'supplier' => 'Kolektor Jakarta',
                'kondisi' => 'Lightly Played',
                'stok' => 6,
                'harga' => 185000,
                'deskripsi' => 'Handtrap staple kompetitif, sedikit whitening tipis di sudut.',
            ],
            [
                'kode' => 'BP01-EN040',
                'nama' => 'Infinite Impermanence',
                'kategori' => 'Singles',
                'set_booster' => 'Buster Protocol',
                'rarity' => 'Ultra Rare',
                'tipe_kartu' => 'Trap',
                'supplier' => 'Kolektor Bandung',
                'kondisi' => 'Near Mint',
                'stok' => 8,
                'harga' => 140000,
                'deskripsi' => 'Staple Trap negate monster effect dari tangan.',
            ],
            [
                'kode' => 'BOX-RC02',
                'nama' => '25th Anniversary Rarity Collection II Box',
                'kategori' => 'Sealed Box',
                'set_booster' => 'Rarity Collection 2',
                'rarity' => 'Normal',
                'tipe_kartu' => 'Sealed',
                'supplier' => 'PT Hobby Nusantara',
                'kondisi' => 'Brand New Sealed',
                'stok' => 5,
                'harga' => 1350000,
                'deskripsi' => '1 Box segel pabrik berisi 18 booster pack.',
            ],
            [
                'kode' => 'PCK-CR01',
                'nama' => 'Chaos Origin AE Booster Pack',
                'kategori' => 'Booster Pack',
                'set_booster' => 'Chaos Origin AE',
                'rarity' => 'Normal',
                'tipe_kartu' => 'Sealed',
                'supplier' => 'PT Hobby Nusantara',
                'kondisi' => 'Brand New Sealed',
                'stok' => 24,
                'harga' => 45000,
                'deskripsi' => 'Booster pack Asian-English segel original.',
            ],
            [
                'kode' => 'SD-FK01',
                'nama' => 'Structure Deck: Fire Kings',
                'kategori' => 'Core Deck',
                'set_booster' => 'Buster Protocol',
                'rarity' => 'Ultra Rare',
                'tipe_kartu' => 'Sealed',
                'supplier' => 'PT Hobby Nusantara',
                'kondisi' => 'Brand New Sealed',
                'stok' => 7,
                'harga' => 195000,
                'deskripsi' => 'Deck siap main 40+ kartu lengkap dengan kartu promo.',
            ],
            [
                'kode' => 'ACC-SLV01',
                'nama' => 'Japanese Size Matte Card Sleeves (60pcs)',
                'kategori' => 'Accessories',
                'set_booster' => 'Accessories',
                'rarity' => 'Normal',
                'tipe_kartu' => 'Accessories',
                'supplier' => 'Toko Duelist ID',
                'kondisi' => 'Damaged',
                'stok' => 2,
                'harga' => 65000,
                'deskripsi' => 'Kemasan luar penyok ringan saat pengiriman, isi aman.',
            ],
        ];

        foreach ($items as $item) {
            InventarisItem::updateOrCreate(['kode' => $item['kode']], $item);
        }

        $attributes = [
            'kategori' => ['Sealed Box', 'Booster Pack', 'Core Deck', 'Singles', 'Accessories'],
            'set_booster' => ['Chaos Origin AE', 'Buster Protocol', 'Rarity Collection 2', 'Accessories'],
            'rarity' => [
                'Normal',
                'Normal Parallel',
                'Rare',
                'Super Rare',
                'Ultra Rare',
                'Secret Rare',
                'Ultimate Rare',
                'Collector Rare',
                'Extra Secret Rare',
                'Quarter Century Secret Rare',
            ],
        ];

        foreach ($attributes as $type => $names) {
            foreach ($names as $name) {
                TcgAttribute::updateOrCreate(['type' => $type, 'name' => $name]);
            }
        }
    }
}
