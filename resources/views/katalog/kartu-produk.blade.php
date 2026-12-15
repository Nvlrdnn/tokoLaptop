@php
    $brand = $produk->merek ?? explode(' ', trim($produk->nama_laptop))[0];
    $harga = $produk->harga_jual ?? $produk->harga;
    $kategori = $kategoriProduk($produk);
    $penggunaan = $infoAksesori[$produk->nama_laptop][1] ?? '';
    $label = $kategoriAksesori[$kategori] ?? $brand;
    $hargaRupiah = 'Rp ' . number_format($harga, 0, ',', '.');
    $pesan = "Halo Admin TechLaptop, saya tertarik dengan {$produk->nama_laptop} seharga {$hargaRupiah}. Apakah produk ini masih tersedia?";
    $waUrl = 'https://wa.me/6281234567890?text=' . urlencode($pesan);
@endphp

<article class="product-card min-w-0 bg-white border border-gray-300 rounded-md overflow-hidden flex flex-col hover:border-red-400 transition-colors"
         data-brand="{{ strtolower($brand) }}" data-category="{{ $kategori }}"
         data-usage="{{ $penggunaan }}"
         data-search="{{ $penggunaan }} {{ $kategori }} {{ $produk->nama_laptop }} {{ $produk->spesifikasi }} {{ $brand }}"
         data-price="{{ $harga }}" data-stock="{{ $produk->stok }}" data-order="{{ $loop->index }}">
    <div class="relative border-b border-gray-100">
        <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_laptop }}" loading="lazy"
             class="w-full h-48 object-contain px-5 pt-8 pb-3">
        <span class="absolute top-3 left-3 text-xs font-semibold text-gray-600 bg-gray-100 px-2 py-1 rounded">
            {{ $label }}
        </span>
        @if($penggunaan)
            <span class="absolute top-3 right-3 text-xs font-medium text-red-800 bg-red-50 px-2 py-1 rounded">
                {{ $penggunaan }}
            </span>
        @endif
    </div>
    <div class="flex flex-col flex-1 p-4">
        <h3 class="font-semibold text-gray-900">{{ $produk->nama_laptop }}</h3>
        <p class="text-sm text-gray-600 line-clamp-3 mt-1 mb-4">{{ $produk->spesifikasi }}</p>
        <div class="mt-auto">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xl font-bold text-red-700">{{ $hargaRupiah }}</p>
                <span class="text-xs text-green-800 bg-green-50 rounded px-2 py-1">Stok {{ $produk->stok }}</span>
            </div>
            <div class="grid grid-cols-[1fr_1fr_auto] gap-2 mt-4 text-sm font-semibold">
                <button type="button" class="border rounded hover:bg-gray-50 py-2"
                        data-title="{{ $produk->nama_laptop }}" data-brand="{{ $penggunaan ? $label . ' • ' . $penggunaan : $label }}"
                        data-specs="{{ $produk->spesifikasi }}" data-price="{{ $hargaRupiah }}"
                        data-stock="{{ $produk->stok }}" data-wa="{{ $waUrl }}"
                        onclick="openDetailModal(this)">Detail</button>
                <a href="{{ route('checkout.create', $produk->id) }}"
                   class="bg-gray-100 text-gray-800 hover:bg-red-800 hover:text-white text-center rounded py-2 transition">
                    Beli
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   aria-label="Hubungi admin tentang {{ $produk->nama_laptop }}" title="Hubungi admin"
                   class="border rounded hover:bg-gray-50 px-3 py-2 text-center">
                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</article>
