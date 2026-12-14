<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GudangController extends Controller
{
    public function index()
    {
        $gudangs = Gudang::latest()->get();
        return view('gudang.index', compact('gudangs'));
    }

    private function validatedProduct(Request $request): array
    {
        return $request->validate([
            'kategori'    => ['sometimes', 'required', Rule::in(array_keys(Gudang::KATEGORI))],
            'nama_laptop' => 'required|string|max:150',
            'spesifikasi' => 'required|string',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);
    }

    public function store(Request $request)
    {
        Gudang::create($this->validatedProduct($request));

        return redirect()->route('gudang.index')->with('success', 'Produk berhasil ditambahkan ke gudang!');
    }

    public function update(Request $request, $id)
    {
        $gudang = Gudang::findOrFail($id);

        $gudang->update($this->validatedProduct($request));

        return redirect()->route('gudang.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Gudang::findOrFail($id)->delete();
        return redirect()->route('gudang.index')->with('success', 'Data produk berhasil dihapus!');
    }
}
