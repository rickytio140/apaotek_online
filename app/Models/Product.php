<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // PENTING: Daftarkan semua kolom agar diizinkan menyimpan data
    protected $fillable = [
        'name',
        'price',
        'category_id',
        'description',
        'image',
    ];

    // Hubungan relasi ke tabel kategory
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}