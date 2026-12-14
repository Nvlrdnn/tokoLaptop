<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gudang extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'laptop' => 'Laptop',
        'mouse' => 'Mouse',
        'keyboard' => 'Keyboard',
        'mousepad' => 'Mousepad',
        'headset' => 'Headset',
    ];

    protected $fillable = ['nama_laptop', 'spesifikasi', 'stok', 'harga', 'kategori'];

    public function getGambarUrlAttribute()
    {
        $folder = $this->kategori === 'laptop' ? 'laptops' : 'aksesori';
        $path = 'images/' . $folder . '/' . Str::slug($this->nama_laptop) . '.jpg';

        return asset(is_file(public_path($path)) ? $path : "images/{$folder}/default.svg");
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}
