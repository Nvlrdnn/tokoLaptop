<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Gudang extends Model
{
    use HasFactory;

    protected $fillable = ['nama_laptop', 'spesifikasi', 'stok', 'harga'];

    // Nama dan kategori produk bisa berubah tanpa memutus tautan foto.
    public function lokasiFoto(): string
    {
        $key = $this->getKey() . '-' . ($this->created_at?->timestamp ?? 0);

        return Storage::disk('local')->path("foto-produk/{$key}");
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->exists && is_file($this->lokasiFoto())) {
            return route('produk.foto', $this->getKey());
        }

        $slug = Str::slug($this->nama_laptop);
        foreach (["laptops/$slug.jpg", "aksesori/$slug.jpg", "aksesori/$slug.png", "aksesori/$slug.webp"] as $foto) {
            if (is_file(public_path("images/$foto"))) {
                return asset("images/$foto");
            }
        }

        $folder = ($this->kategori ?? 'laptop') === 'laptop' ? 'laptops' : 'aksesori';

        return asset("images/$folder/default.svg");
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}
