<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarisItem extends Model
{
    use HasFactory;

    protected $table = 'inventaris_items';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'set_booster',
        'rarity',
        'tipe_kartu',
        'supplier',
        'kondisi',
        'stok',
        'harga',
        'deskripsi',
    ];
}
