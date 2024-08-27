<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $fillable = [
        'gambar',
        // 'deskripsi', // Hapus deskripsi dari fillable jika tidak ingin diisi mass-assignable
    ];

    // Jika ingin memastikan bahwa deskripsi bisa diakses, tapi tidak bisa diisi mass-assignable
    // tambahkan `hidden` untuk menyembunyikan kolom ini dalam array representasi model
    protected $hidden = [
        'deskripsi', // Tambahkan deskripsi jika ingin menyembunyikan kolom ini dari array atau JSON representasi model
    ];
}
