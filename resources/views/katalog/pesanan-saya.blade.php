<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - TechLaptop Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('katalog.index') }}" class="text-lg font-bold text-red-700">TechLaptop Store</a>
            <a href="{{ route('katalog.index') }}" class="text-sm font-medium text-slate-600 hover:text-red-700">← Lanjut Belanja</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Riwayat & Konfirmasi Pesanan Saya</h1>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm p-4 rounded-xl mb-6 font-medium">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-4 rounded-xl mb-6 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($pesanans as $item)
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                        <div>
                            <span class="text-xs font-mono font-bold text-slate-500">{{ $item->kode_pesanan }}</span>
                            <span class="text-xs text-slate-400 ml-2">• {{ $item->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        @if ($item->status === 'Dibatalkan')
                            <span class="text-xs font-semibold bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                {{ $item->status }}
                            </span>
                        @else
                            <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full">
                                {{ $item->status }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-xs text-slate-400">Produk</p>
                            <p class="font-bold text-slate-900">{{ $item->gudang->nama_laptop }}</p>
                            <p class="text-slate-600">{{ $item->jumlah }} Unit</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Pengiriman & Pembayaran</p>
                            <p class="font-semibold text-slate-800">{{ $item->ekspedisi }} (Ongkir Rp {{ number_format($item->ongkir, 0, ',', '.') }})</p>
                            <p class="text-slate-600">{{ $item->metode_pembayaran }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $item->alamat }}</p>
                        </div>
                        <div class="md:text-right flex flex-col justify-between items-start md:items-end gap-3">
                            <div>
                                <p class="text-xs text-slate-400">Total Pembayaran</p>
                                <p class="text-lg font-bold text-red-700">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p>
                            </div>

                            @if ($item->status === 'Pesanan Dikonfirmasi')
                                <form action="{{ route('pesanan.cancel', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan {{ $item->kode_pesanan }}?')">
                                    @csrf
                                    <button type="submit"
                                        class="border border-red-700 text-red-700 hover:bg-red-700 hover:text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-xl p-12 text-center text-slate-500">
                    Belum ada pesanan. <a href="{{ route('katalog.index') }}" class="text-red-700 font-semibold hover:underline">Mulai belanja sekarang</a>.
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>