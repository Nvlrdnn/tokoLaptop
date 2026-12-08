<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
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