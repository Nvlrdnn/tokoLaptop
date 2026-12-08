<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create($id)
    {
        $laptop = Gudang::findOrFail($id);
        return view('katalog.checkout', compact('laptop'));
    }

    public function store(Request $request, $id)
    {
        $laptop = Gudang::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $laptop->stok,
            'alamat' => 'required|string|min:10',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,COD',
        ]);

        DB::transaction(function () use ($request, $laptop) {
            Pesanan::create([
                'kode_pesanan' => 'ORD-' . date('YmdHis') . '-' . rand(100, 999),
                'user_id' => Auth::id(),
                'gudang_id' => $laptop->id,
                'jumlah' => $request->jumlah,
                'total_harga' => $laptop->harga * $request->jumlah,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'Diproses',
            ]);

            $laptop->decrement('stok', $request->jumlah);
        });

        return redirect()->route('pesanan.history')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function history()
    {
        $pesanans = Pesanan::with('gudang')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('katalog.pesanan-saya', compact('pesanans'));
    }
}