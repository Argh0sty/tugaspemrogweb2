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
        'supplier',
        'kondisi',
        'stok',
        'harga',
        'deskripsi',
    ];
}
