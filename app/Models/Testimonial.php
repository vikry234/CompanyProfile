<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input ke database
    protected $fillable = [
        'nama',
        'jabatan',
        'judul_singkat',
        'pesan',
        'avatar'
    ];
}
