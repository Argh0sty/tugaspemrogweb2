<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TcgAttribute extends Model
{
    use HasFactory;

    protected $table = 'tcg_attributes';

    protected $fillable = [
        'type',
        'name',
    ];
}
