<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Mass Assignment: Field yang diizinkan untuk diisi secara massal
    protected $fillable = ['nama', 'kategori', 'stok']; 
}
