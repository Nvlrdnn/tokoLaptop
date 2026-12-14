<?php

namespace Database\Seeders;

use App\Models\Gudang;
use Illuminate\Database\Seeder;

class AksesoriSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            'mouse' => [
                'nama_laptop' => 'Logitech G102 LIGHTSYNC',
                'spesifikasi' => 'Mouse gaming berkabel dengan lampu RGB dan enam tombol.',
                'harga' => 229000,
                'stok' => 12,
            ],
            'keyboard' => [
                'nama_laptop' => 'Logitech K120',
                'spesifikasi' => 'Keyboard USB ukuran penuh dengan tombol angka terpisah.',
                'harga' => 149000,
                'stok' => 10,
            ],
            'mousepad' => [
                'nama_laptop' => 'SteelSeries QcK Medium',
                'spesifikasi' => 'Mousepad kain hitam dengan alas karet antiselip.',
                'harga' => 199000,
                'stok' => 8,
            ],
            'headset' => [
                'nama_laptop' => 'Logitech H111',
                'spesifikasi' => 'Headset stereo dengan mikrofon putar dan konektor audio 3,5 mm.',
                'harga' => 169000,
                'stok' => 6,
            ],
        ];

        foreach ($produk as $kategori => $item) {
            Gudang::firstOrCreate(
                ['nama_laptop' => $item['nama_laptop']],
                ['kategori' => $kategori] + $item
            );
        }
    }
}
