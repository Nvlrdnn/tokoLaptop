<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GudangController extends Controller
{
    public function index()
    {
        $gudangs = Gudang::latest()->get();
        return view('gudang.index', compact('gudangs'));
    }

    public function foto(Gudang $gudang)
    {
        $path = $gudang->lokasiFoto();
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => File::mimeType($path),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function store(Request $request)
    {
        $this->simpan($request, new Gudang());

        return redirect()->route('gudang.index')->with('success', 'Produk berhasil ditambahkan ke gudang!');
    }

    public function update(Request $request, $id)
    {
        $this->simpan($request, Gudang::findOrFail($id));

        return redirect()->route('gudang.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    private function simpan(Request $request, Gudang $produk): void
    {
        $data = $request->validate([
            'nama_laptop' => 'required|string|max:150',
            'spesifikasi' => 'required|string',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|bail|file|max:2048|image|mimes:jpeg,jpg,png,webp|dimensions:max_width=6000,max_height=6000',
        ], [
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
            'gambar.dimensions' => 'Panjang dan lebar foto masing-masing maksimal 6000 piksel.',
            'gambar.*' => 'Pilih foto JPG, PNG, atau WebP yang valid.',
        ]);

        $foto = $data['gambar'] ?? null;
        unset($data['gambar']);

        DB::transaction(function () use ($produk, $data, $foto) {
            $produk->fill($data)->save();
            if ($foto) {
                $path = $produk->lokasiFoto();
                File::ensureDirectoryExists(dirname($path));
                File::replace($path, $foto->get(), 0644);
            }
        });
    }

    public function destroy($id)
    {
        $produk = Gudang::findOrFail($id);
        $produk->delete();
        File::delete($produk->lokasiFoto());

        return redirect()->route('gudang.index')->with('success', 'Produk berhasil dihapus!');
    }
}
