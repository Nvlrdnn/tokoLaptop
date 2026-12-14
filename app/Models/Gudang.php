<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gudang extends Model
{
    use HasFactory;

    protected $fillable = ['nama_laptop', 'spesifikasi', 'stok', 'harga'];

    public function getGambarUrlAttribute()
    {
        $path = 'images/laptops/' . Str::slug($this->nama_laptop) . '.jpg';

        return asset(is_file(public_path($path)) ? $path : 'images/laptops/default.svg');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}
