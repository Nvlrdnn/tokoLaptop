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
            'ekspedisi' => 'required|in:J&T Express,JNE Reguler,SiCepat REG',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet (Dana/OVO/GoPay),COD (Bayar di Tempat)',
        ]);

        $tarifOngkir = [
            'J&T Express' => 25000,
            'JNE Reguler' => 28000,
            'SiCepat REG' => 22000,
        ];

        $ongkir = $tarifOngkir[$request->ekspedisi] ?? 25000;
        $totalHarga = ($laptop->harga * $request->jumlah) + $ongkir;

        DB::transaction(function () use ($request, $laptop, $ongkir, $totalHarga) {
            Pesanan::create([
                'kode_pesanan' => 'ORD-' . date('YmdHis') . '-' . rand(100, 999),
                'user_id' => Auth::id(),
                'gudang_id' => $laptop->id,
                'jumlah' => $request->jumlah,
                'ekspedisi' => $request->ekspedisi,
                'ongkir' => $ongkir,
                'total_harga' => $totalHarga,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'Pesanan Dikonfirmasi',
            ]);

            $laptop->decrement('stok', $request->jumlah);
        });

        return redirect()->route('pesanan.history')
            ->with('success', 'Pesanan berhasil dikonfirmasi! Stok unit telah diamankan untuk Anda.');
    }

    public function history()
    {
        $pesanans = Pesanan::with('gudang')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('katalog.pesanan-saya', compact('pesanans'));
    }

    public function statuses()
    {
        $statuses = Pesanan::where('user_id', Auth::id())
            ->get(['id', 'status'])
            ->pluck('tahap', 'id');

        return response()->json($statuses)->header('Cache-Control', 'private, no-store');
    }

    public function cancel($id)
    {
        return DB::transaction(function () use ($id) {
            // Periksa ulang setelah mengunci pesanan, termasuk saat halaman pelanggan belum diperbarui.
            $pesanan = Pesanan::where('user_id', Auth::id())->lockForUpdate()->findOrFail($id);

            if ($pesanan->tahap !== 'Pesanan Dikonfirmasi') {
                return back()->withErrors(['status' => 'Pesanan ini tidak dapat dibatalkan.']);
            }

            $pesanan->update(['status' => 'Dibatalkan']);
            $pesanan->gudang()->increment('stok', $pesanan->jumlah);

            return back()->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dibatalkan dan stok unit telah dikembalikan.');
        });
    }
}
