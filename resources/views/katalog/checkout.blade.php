<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout & Konfirmasi Pesanan - TechLaptop Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('katalog.index') }}" class="text-lg font-bold text-red-700">TechLaptop Store</a>
            <a href="{{ route('katalog.index') }}" class="text-sm text-slate-600 hover:text-red-700">← Kembali ke Katalog</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Checkout & Konfirmasi Pesanan</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-4 rounded-xl mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('checkout.store', $laptop->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            <!-- Kolom Kiri: Form Pengiriman, Ekspedisi & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Info Produk -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3">1. Produk yang Dibeli</h2>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase px-2 py-0.5 bg-slate-100 text-slate-600 rounded">{{ $laptop->merek ?? ucfirst($laptop->kategori) }}</span>
                            <h3 class="text-lg font-bold text-slate-900 mt-1">{{ $laptop->nama_laptop }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $laptop->spesifikasi }}</p>
                            <p class="text-sm font-bold text-red-700 mt-2">Rp {{ number_format($laptop->harga, 0, ',', '.') }} / unit</p>
                        </div>
                        <div class="w-full sm:w-36">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah (Stok: {{ $laptop->stok }})</label>
                            <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="{{ $laptop->stok }}" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-slate-900 font-semibold focus:outline-none focus:border-red-700">
                        </div>
                    </div>
                </div>

                <!-- Alamat & Jasa Ekspedisi -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">2. Alamat & Jasa Ekspedisi</h2>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Alamat Lengkap Penerima</label>
                        <textarea name="alamat" rows="3" required
                            class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-red-700"
                            placeholder="Contoh: Jl. Pemuda No. 12, RT 02/RW 03, Kec. Jepara, Kab. Jepara, Jawa Tengah (Kode Pos 59411)">{{ old('alamat') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">Pilih Jasa Ekspedisi</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="border border-slate-300 rounded-lg p-3 cursor-pointer hover:border-red-700 flex items-start gap-2.5">
                                <input type="radio" name="ekspedisi" value="J&T Express" data-ongkir="25000" checked class="mt-1 text-red-700 focus:ring-red-700">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">J&T Express</p>
                                    <p class="text-xs text-slate-500">Estimasi 2-3 hari</p>
                                    <p class="text-xs font-semibold text-red-700 mt-1">Rp 25.000</p>
                                </div>
                            </label>
                            <label class="border border-slate-300 rounded-lg p-3 cursor-pointer hover:border-red-700 flex items-start gap-2.5">
                                <input type="radio" name="ekspedisi" value="JNE Reguler" data-ongkir="28000" class="mt-1 text-red-700 focus:ring-red-700">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">JNE Reguler</p>
                                    <p class="text-xs text-slate-500">Estimasi 2-4 hari</p>
                                    <p class="text-xs font-semibold text-red-700 mt-1">Rp 28.000</p>
                                </div>
                            </label>
                            <label class="border border-slate-300 rounded-lg p-3 cursor-pointer hover:border-red-700 flex items-start gap-2.5">
                                <input type="radio" name="ekspedisi" value="SiCepat REG" data-ongkir="22000" class="mt-1 text-red-700 focus:ring-red-700">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">SiCepat REG</p>
                                    <p class="text-xs text-slate-500">Estimasi 2-3 hari</p>
                                    <p class="text-xs font-semibold text-red-700 mt-1">Rp 22.000</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3">3. Metode Pembayaran</h2>
                    <div class="space-y-2.5">
                        <label class="flex items-center justify-between border border-slate-300 rounded-lg p-3.5 cursor-pointer hover:border-red-700">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="metode_pembayaran" value="Transfer Bank" checked class="text-red-700 focus:ring-red-700">
                                <span class="text-sm font-semibold text-slate-800">Transfer Bank (BCA / BRI / Mandiri)</span>
                            </div>
                            <span class="text-xs text-slate-400">Verifikasi Otomatis</span>
                        </label>
                        <label class="flex items-center justify-between border border-slate-300 rounded-lg p-3.5 cursor-pointer hover:border-red-700">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="metode_pembayaran" value="E-Wallet (Dana/OVO/GoPay)" class="text-red-700 focus:ring-red-700">
                                <span class="text-sm font-semibold text-slate-800">E-Wallet (DANA / OVO / GoPay / QRIS)</span>
                            </div>
                            <span class="text-xs text-slate-400">Instan</span>
                        </label>
                        <label class="flex items-center justify-between border border-slate-300 rounded-lg p-3.5 cursor-pointer hover:border-red-700">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="metode_pembayaran" value="COD (Bayar di Tempat)" class="text-red-700 focus:ring-red-700">
                                <span class="text-sm font-semibold text-slate-800">COD (Bayar Tunai ke Kurir)</span>
                            </div>
                            <span class="text-xs text-slate-400">Bayar Saat Sampai</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan & Konfirmasi Pesanan -->
            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm sticky top-24">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Ringkasan Pesanan</h2>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Pemesan</span>
                            <span class="font-semibold text-slate-900">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Produk</span>
                            <span id="subtotalText" class="font-semibold text-slate-900">Rp {{ number_format($laptop->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Ongkos Kirim</span>
                            <span id="ongkirText" class="font-semibold text-slate-900">Rp 25.000</span>
                        </div>
                        <div class="border-t border-slate-200 pt-3 flex justify-between items-center">
                            <span class="font-bold text-slate-900">Total Bayar</span>
                            <span id="totalText" class="text-lg font-bold text-red-700">Rp {{ number_format($laptop->harga + 25000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full mt-6 bg-red-700 hover:bg-red-800 text-white font-semibold py-3 rounded-lg transition shadow-sm">
                        Konfirmasi Pesanan →
                    </button>
                    <p class="text-xs text-slate-400 text-center mt-3">
                        Dengan mengklik tombol di atas, pesanan Anda akan langsung diproses dan stok dikunci.
                    </p>
                </div>
            </div>
        </form>
    </main>

    <script>
        const hargaSatuan = {{ $laptop->harga }};
        const inputJumlah = document.getElementById('jumlah');
        const radioEkspedisi = document.querySelectorAll('input[name="ekspedisi"]');

        function hitungTotal() {
            const qty = Math.max(1, parseInt(inputJumlah.value) || 1);
            const selectedEkspedisi = document.querySelector('input[name="ekspedisi"]:checked');
            const ongkir = parseInt(selectedEkspedisi.dataset.ongkir) || 25000;
            const subtotal = hargaSatuan * qty;
            const total = subtotal + ongkir;

            document.getElementById('subtotalText').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('ongkirText').textContent = 'Rp ' + ongkir.toLocaleString('id-ID');
            document.getElementById('totalText').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        inputJumlah.addEventListener('input', hitungTotal);
        radioEkspedisi.forEach(r => r.addEventListener('change', hitungTotal));
    </script>
</body>
</html>