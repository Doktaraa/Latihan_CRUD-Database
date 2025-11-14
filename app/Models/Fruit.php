<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fruit extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'nama_buah',
        'harga',
        'foto',
    ];
}