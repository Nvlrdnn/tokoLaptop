<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    public const TAHAP = [
        'Pesanan Dikonfirmasi' => 'Dikonfirmasi',
        'Dikemas' => 'Dikemas',
        'Dikirim' => 'Dikirim',
        'Diterima' => 'Diterima',
    ];

    // Pesanan lama dapat memakai nilai bawaan dari migrasi.
    public function getTahapAttribute(): string
    {
        return match (strtolower(trim($this->status))) {
            'dikonfirmasi', 'pesanan dikonfirmasi' => 'Pesanan Dikonfirmasi',
            'dikemas', 'sedang dikemas', 'pesanan dikemas' => 'Dikemas',
            'dikirim', 'sedang dikirim', 'pesanan dikirim', 'dalam pengiriman' => 'Dikirim',
            'diterima', 'pesanan diterima', 'selesai' => 'Diterima',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }

    protected $fillable = [
        'kode_pesanan', 'user_id', 'gudang_id', 'jumlah',
        'ekspedisi', 'ongkir', 'total_harga', 'alamat',
        'metode_pembayaran', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }
}
