<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - TechLaptop Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [hidden] { display: none !important; }
        .tahap { display: flex; margin: 0 -6px; }
        .tahap li { flex: 1; position: relative; text-align: center; color: #64748b; font-size: clamp(10px, 2.7vw, 13px); }
        .tahap li::before {
            content: ""; display: block; margin: 3px auto 9px; width: 12px; height: 12px;
            border-radius: 50%; background: #cbd5e1; position: relative; z-index: 1;
        }
        .tahap li + li::after {
            content: ""; position: absolute; top: 8px; right: 50%; width: 100%; height: 2px; background: #e2e8f0;
        }
        .tahap li.aktif { color: #991b1b; font-weight: 600; }
        .tahap li.aktif::before, .tahap li.aktif::after { background: #b91c1c; }
        .tahap li[aria-current="step"]::before { box-shadow: 0 0 0 4px #fee2e2; }
        [data-status="Dibatalkan"] [data-label] { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('katalog.index') }}" class="text-lg font-bold text-red-700">TechLaptop Store</a>
            <a href="{{ route('katalog.index') }}" class="text-sm font-medium text-slate-600 hover:text-red-700">← Lanjut Belanja</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-2xl font-bold text-slate-900">Pesanan Saya</h1>
            @if($pesanans->isNotEmpty())
                <p id="sinkron" class="text-xs text-slate-600">Status diperbarui otomatis setiap 5 detik</p>
            @endif
        </div>
        @php($tahapan = \App\Models\Pesanan::TAHAP)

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
                @php($posisi = array_search($item->tahap, array_keys($tahapan), true))
                <article class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm"
                         data-pesanan="{{ $item->id }}" data-status="{{ $item->tahap }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                        <div>
                            <span class="text-xs font-mono font-bold text-slate-500">{{ $item->kode_pesanan }}</span>
                            <span class="text-xs text-slate-400 ml-2">• {{ $item->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <span data-label aria-live="polite" class="text-xs font-semibold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                            {{ $item->tahap }}
                        </span>
                    </div>

                    <div data-pengiriman class="mb-5 py-3" @if($posisi === false) hidden @endif>
                        <ol class="tahap" aria-label="Tahap pengiriman">
                            @foreach($tahapan as $status => $label)
                                <li @class(['aktif' => $posisi !== false && $loop->index <= $posisi])
                                    @if($item->tahap === $status) aria-current="step" @endif>{{ $label }}</li>
                            @endforeach
                        </ol>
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

                            @if ($item->tahap === 'Pesanan Dikonfirmasi')
                                <form data-batal action="{{ route('pesanan.cancel', $item->id) }}" method="POST"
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
                </article>
            @empty
                <div class="bg-white border border-slate-200 rounded-xl p-12 text-center text-slate-500">
                    Belum ada pesanan. <a href="{{ route('katalog.index') }}" class="text-red-700 font-semibold hover:underline">Mulai belanja sekarang</a>.
                </div>
            @endforelse
        </div>
    </main>
    @if($pesanans->isNotEmpty())
    <script>
        const tahap = @json(array_keys($tahapan));
        const kartu = [...document.querySelectorAll('[data-pesanan]')];
        const info = document.getElementById('sinkron');
        let timer, memuat = false;

        function tampilkan(el, status) {
            if (el.dataset.status === status) return;
            el.dataset.status = status;
            el.querySelector('[data-label]').textContent = status;
            const posisi = tahap.indexOf(status);
            el.querySelector('[data-pengiriman]').hidden = posisi < 0;
            el.querySelectorAll('.tahap li').forEach((langkah, i) => {
                langkah.classList.toggle('aktif', i <= posisi);
                if (i === posisi) langkah.setAttribute('aria-current', 'step');
                else langkah.removeAttribute('aria-current');
            });
            if (status !== tahap[0]) el.querySelector('[data-batal]')?.remove();
        }

        function masihAktif() {
            return kartu.some(el => !['Diterima', 'Dibatalkan'].includes(el.dataset.status));
        }

        async function periksa() {
            clearTimeout(timer);
            if (memuat || document.hidden || !masihAktif()) return;
            memuat = true;
            const controller = new AbortController();
            const batas = setTimeout(() => controller.abort(), 10000);
            try {
                const hasil = await fetch("{{ route('pesanan.status', [], false) }}", {
                    headers: { Accept: 'application/json' }, cache: 'no-store', signal: controller.signal
                });
                if ([401, 403].includes(hasil.status)) {
                    info.textContent = 'Silakan login kembali untuk memeriksa pesanan.';
                    return;
                }
                if (!hasil.ok) throw new Error();
                const daftar = await hasil.json();
                kartu.forEach(el => tampilkan(el, daftar[el.dataset.pesanan] ?? 'Tidak tersedia'));
                info.textContent = 'Terakhir dicek pukul ' + new Date().toLocaleTimeString('id-ID');
            } catch {
                info.textContent = 'Gagal memeriksa status. Mencoba lagi dalam 5 detik…';
            } finally {
                clearTimeout(batas);
                memuat = false;
            }
            if (!document.hidden && masihAktif()) timer = setTimeout(periksa, 5000);
        }

        document.addEventListener('visibilitychange', periksa);
        if (masihAktif()) timer = setTimeout(periksa, 5000);
        else info.textContent = 'Tidak ada pengiriman aktif';
    </script>
    @endif
</body>
</html>
