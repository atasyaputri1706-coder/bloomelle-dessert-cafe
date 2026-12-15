<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    protected $table = 'desserts';

    protected $fillable = [
        'id_dessert',
        'gambar',
        'nama_dessert',
        'komposisi',
        'harga',
        'kategori',
    ];
}
