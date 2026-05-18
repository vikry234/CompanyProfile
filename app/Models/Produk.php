<?php // app/Models/Produk.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data bisa disimpan ke database
    protected $fillable = [
        'nama_produk',
        'slug',
        'kategori',
        'harga',
        'deskripsi',
        'gambar'
    ];
}
