<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechLaptop Store - Katalog Laptop dan Aksesori</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        [hidden] {
            display: none !important;
        }

        dialog {
            margin: auto;
        }

        dialog::backdrop {
            background: rgba(0, 0, 0, 0.5);
        }

        [data-dashboard-nav] [aria-pressed="true"] {
            color: #b91c1c;
            border-color: #b91c1c;
        }

        [data-menu-katalog][aria-pressed="true"],
        .catalog-filter[aria-pressed="true"] {
            background: #b91c1c;
            color: white;
        }

        .catalog-filter[aria-pressed="false"]:hover {
            background: #f3f4f6;
        }

        [data-banner] [data-slide] { touch-action: pan-y pinch-zoom; }
        [data-dot]::before {
            content: "";
            display: block;
            width: 8px;
            height: 8px;
            margin: auto;
            border-radius: 50%;
            background: #9ca3af;
        }
        [data-dot][aria-current="true"]::before { background: #b91c1c; }
        @media (prefers-reduced-motion: no-preference) {
            [data-banner] [data-slide]:not([hidden]) { animation: produk-masuk .35s ease-out; }
            @keyframes produk-masuk {
                from { opacity: 0; transform: translateX(8px); }
                to { opacity: 1; transform: translateX(0); }
            }
        }
    </style>

</head>

<body class="bg-gray-100 text-gray-800 font-sans min-h-screen flex flex-col">

    @php
        $kategoriAksesori = [
            'mouse' => 'Mouse', 'keyboard' => 'Keyboard', 'mousepad' => 'Mousepad',
            'headphone' => 'Headphone', 'webcam' => 'Webcam', 'kursi gaming' => 'Kursi Gaming',
        ];
        // Kategori cadangan dan tipe penggunaan untuk katalog tanpa kolom tersebut.
        $infoAksesori = [
            'Logitech C270 HD' => ['webcam', 'Normal'],
            'Razer Iskur V2 X' => ['kursi gaming', 'Gaming'],
            'ASUS Webcam C3' => ['webcam', 'Silent'],
            'IKEA MATCHSPEL' => ['kursi gaming', 'Normal'],
            'Razer Kiyo V2 X' => ['webcam', 'Gaming'],
            'MSI MAG CH120 X' => ['kursi gaming', 'Silent'],
            'Creative Live! Cam Sync V3' => ['webcam', 'Normal'],
            'ASUS ROG Chariot Core' => ['kursi gaming', 'Gaming'],
            'Elgato Facecam MK.2' => ['webcam', 'Gaming'],
            'COUGAR Armor One' => ['kursi gaming', 'Gaming'],
            'Razer DeathAdder Essential' => ['mouse', 'Gaming'],
            'ASUS Marshmallow KW100' => ['keyboard', 'Silent'],
            'Logitech Desk Mat Studio Series' => ['mousepad', 'Normal'],
            'Soundcore Q20i' => ['headphone', 'Silent'],
            'ASUS Marshmallow MD100' => ['mouse', 'Silent'],
            'Keychron K2 Ultra 8K' => ['keyboard', 'Gaming'],
            'Razer Gigantus V2 Medium' => ['mousepad', 'Gaming'],
            'Logitech H151' => ['headphone', 'Normal'],
            'Xiaomi Wireless Mouse Lite 2' => ['mouse', 'Normal'],
            'SteelSeries Apex 3' => ['keyboard', 'Gaming'],
            'IKEA SUSIG' => ['mousepad', 'Silent'],
            'Razer BlackShark V2 X' => ['headphone', 'Gaming'],
            'SteelSeries Rival 3 Wireless' => ['mouse', 'Gaming'],
            'Logitech Wave Keys' => ['keyboard', 'Normal'],
            'ASUS TUF Gaming P1' => ['mousepad', 'Gaming'],
            'Sennheiser HD 560S' => ['headphone', 'Normal'],
            'Logitech M196' => ['mouse', 'Normal'],
            'Razer Ornata V3 X' => ['keyboard', 'Silent'],
            'Keychron Desk Mat' => ['mousepad', 'Normal'],
            'SteelSeries Arctis Nova 1' => ['headphone', 'Gaming'],
        ];

        $kategoriProduk = static function ($item) use ($infoAksesori) {
            $kategori = strtolower(trim($item->kategori ?? ''));
            // Produk lama bisa mendapat nilai bawaan "laptop" saat kolom kategori ditambahkan.
            if ($kategori === '' || $kategori === 'laptop') {
                return $infoAksesori[trim($item->nama_laptop)][0] ?? 'laptop';
            }
            return $kategori === 'headset' ? 'headphone' : $kategori;
        };

        [$aksesori, $laptop] = $laptops->partition(fn ($item) =>
            isset($kategoriAksesori[$kategoriProduk($item)])
        );
        $merekLaptop = [
            'asus' => 'ASUS', 'lenovo' => 'Lenovo', 'acer' => 'Acer', 'hp' => 'HP',
            'apple' => 'Apple', 'msi' => 'MSI', 'dell' => 'Dell',
        ];
        $katalog = ['laptop' => $laptop, 'aksesori' => $aksesori];
        $nomorAdmin = '0812-3456-7890';
        $waAdmin = 'https://wa.me/62' . substr(preg_replace('/\D/', '', $nomorAdmin), 1);
        $jamOperasional = 'Setiap hari, 09.00–21.00 WIB';
        $menuUtama = [
            'katalog' => ['Katalog', 'fa-store'],
            'profil' => ['Profil', 'fa-circle-info'],
            'kontak' => ['Kontak Admin', 'fa-headset'],
        ];
    @endphp

    <!-- Informasi Toko -->
    <div class="bg-red-700 text-white text-xs py-2">

        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-between gap-2">

            <span>
                <i class="fa-solid fa-shield-halved mr-1"></i>
                Garansi Resmi
            </span>

            <button type="button" data-dashboard="kontak" class="hover:underline">
                <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i>
                Hubungi Kami: {{ $nomorAdmin }}
            </button>

        </div>

    </div>

    <!-- Navbar -->
    <header class="bg-white border-b border-gray-300">

        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-3 lg:gap-5">

            <!-- Logo -->
            <a href="{{ route('katalog.index') }}"
               class="flex items-center gap-3">

                <i class="fa-solid fa-laptop text-2xl sm:text-4xl text-red-700"></i>

                <div>

                    <h1 class="text-lg sm:text-2xl font-bold text-gray-900">
                        TechLaptop<span class="text-red-700"> Store</span>
                    </h1>

                    <p class="text-xs text-gray-500">
                        Laptop dan Aksesori
                    </p>

                </div>

            </a>

            <!-- Pencarian -->
            <div class="flex w-full lg:flex-1 lg:min-w-[220px] lg:max-w-xl order-3 lg:order-none">

                <input type="search"
                       id="searchInput"
                       placeholder="Cari laptop, merek, atau spesifikasi..."
                       aria-label="Cari produk"
                       class="w-full border border-gray-300 rounded-l px-4 py-2.5 text-sm focus:outline-none focus:border-red-600">

                <button type="button"
                        onclick="cariProduk()"
                        aria-label="Cari"
                        class="bg-red-700 hover:bg-red-800 text-white px-5 rounded-r">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>

            </div>

            <!-- Akun -->
            <div>

                @auth
                    <div class="flex flex-wrap items-center gap-3">
                        @if(Auth::user()->role === 'pelanggan')
                            <a href="{{ route('pesanan.history') }}" class="text-sm font-medium text-red-700 hover:underline">
                                Pesanan Saya
                            </a>
                        @endif
                        <span class="text-sm font-medium text-slate-700">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="border border-red-700 text-red-700 hover:bg-red-700 hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-700" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        Login
                    </a>
                @endauth

            </div>

        </div>

        <div class="border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <nav aria-label="Menu utama" data-dashboard-nav class="flex text-sm font-semibold">
                    @foreach($menuUtama as $id => [$label, $ikon])
                        <button type="button" data-dashboard="{{ $id }}" aria-controls="{{ $id }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                class="flex-1 sm:flex-none whitespace-nowrap border-b-[3px] border-transparent px-2 sm:px-4 py-4 hover:text-red-700">
                            <i class="fa-solid {{ $ikon }} mr-2 hidden sm:inline" aria-hidden="true"></i>{{ $label }}
                        </button>
                    @endforeach
                </nav>
                <nav id="pilihanKatalog" aria-label="Pilihan katalog"
                     class="flex rounded-md bg-gray-100 p-1 my-2 text-sm font-medium">
                    @foreach($katalog as $jenis => $produkMenu)
                        <button type="button" data-menu-katalog="{{ $jenis }}" aria-controls="panel-{{ $jenis }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                class="flex-1 sm:flex-none rounded px-4 py-2 hover:text-red-700">
                            <i class="fa-solid {{ $jenis === 'laptop' ? 'fa-laptop' : 'fa-headphones' }} mr-2" aria-hidden="true"></i>{{ ucfirst($jenis) }}
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>

    </header>

    <main class="max-w-7xl mx-auto px-4 py-6 w-full flex-1">

        <div id="katalog">
        @foreach($katalog as $jenis => $daftarProduk)
        @php
            $menuAksesori = $jenis === 'aksesori';
            $namaKatalog = ucfirst($jenis);
            $produkTerbaru = $daftarProduk->take(5)->values();
            $pilihanFilter = $menuAksesori ? $kategoriAksesori : $merekLaptop;
            $judulFilter = $menuAksesori ? 'Kategori Aksesori' : 'Merek Laptop';
            $semuaFilter = $menuAksesori ? 'Semua Kategori' : 'Semua Merek';
        @endphp
        <div id="panel-{{ $jenis }}" data-panel="{{ $jenis }}" @if(!$loop->first) hidden @endif>
        <!-- Banner -->
        <section class="bg-white border border-gray-300 rounded-md mb-6 overflow-hidden">

            <div class="flex flex-col md:flex-row items-center">

                <div class="flex-1 p-7 md:p-10">

                    <p class="text-sm text-red-700 font-semibold mb-3">
                        TECHLAPTOP STORE
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-3">

                        @if($menuAksesori)
                            Aksesori untuk Kerja,<br>
                            Belajar, dan Gaming
                        @else
                            Laptop untuk Kerja,<br>
                            Kuliah, dan Gaming
                        @endif
                    </h2>

                    <p class="text-gray-600 text-sm max-w-md mb-6">
                        @if($menuAksesori)
                            Pilih mouse, keyboard, mousepad, headphone, webcam, atau kursi gaming untuk melengkapi meja Anda.
                        @else
                            Temukan laptop sesuai kebutuhan Anda dengan informasi
                            spesifikasi, harga, dan stok yang tersedia.
                        @endif
                    </p>

                    <button type="button" data-scroll-products
                       class="inline-flex bg-red-700 hover:bg-red-800 text-white px-5 py-3 rounded text-sm font-semibold">

                        Lihat Produk

                        <i class="fa-solid fa-arrow-right ml-2"></i>

                    </button>

                </div>

                @if($produkTerbaru->isNotEmpty())
                    <section data-banner aria-label="Produk terbaru"
                             class="w-full md:w-2/5 self-stretch border-t md:border-t-0 md:border-l border-gray-200 bg-white flex flex-col justify-center px-5 py-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-red-700">Produk terbaru</h3>
                        @foreach($produkTerbaru as $produk)
                            <figure data-slide @if(!$loop->first) hidden @endif>
                                <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_laptop }}"
                                     class="h-40 w-full object-contain">
                                <figcaption class="pt-2">
                                    <p class="font-semibold text-gray-900">{{ $produk->nama_laptop }}</p>
                                    <p class="text-sm text-red-700">Rp {{ number_format($produk->harga_jual ?? $produk->harga, 0, ',', '.') }}</p>
                                </figcaption>
                            </figure>
                        @endforeach
                        @if($produkTerbaru->count() > 1)
                            <div data-controls hidden class="flex items-center gap-2 mt-3 text-sm">
                                <button type="button" data-prev aria-label="Produk sebelumnya" class="border rounded px-3 py-1">&#8592;</button>
                                <div class="flex" role="group" aria-label="Pilih produk">
                                    @foreach($produkTerbaru as $produk)
                                        <button type="button" data-dot class="w-6 h-8"
                                                aria-label="Tampilkan {{ $produk->nama_laptop }}"
                                                aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                                    @endforeach
                                </div>
                                <button type="button" data-next aria-label="Produk berikutnya" class="border rounded px-3 py-1">&#8594;</button>
                                <button type="button" data-play class="ml-auto text-red-700 px-2 py-1">Jeda</button>
                            </div>
                        @endif
                    </section>
                @endif

            </div>

        </section>

        <section data-products aria-labelledby="judulKatalog-{{ $jenis }}"
                 class="grid grid-cols-1 lg:grid-cols-[220px_minmax(0,1fr)] gap-5 scroll-mt-4">
            <aside class="bg-white border border-gray-300 rounded-md h-fit">
                <h3 class="bg-gray-200 px-4 py-3 font-bold border-b">
                    <i class="fa-solid fa-filter mr-2" aria-hidden="true"></i>
                    Filter Produk
                </h3>

                <div class="p-4">
                    <h4 id="judulFilter-{{ $jenis }}" class="font-semibold mb-3">{{ $judulFilter }}</h4>
                    <div role="group" aria-labelledby="judulFilter-{{ $jenis }}" class="space-y-1 text-sm">
                        @foreach(['all' => $semuaFilter] + $pilihanFilter as $key => $nama)
                            <button type="button" data-filter="{{ $key }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                    class="catalog-filter text-left w-full px-3 py-2 rounded">
                                {{ $nama }}
                            </button>
                        @endforeach
                    </div>

                    @if($menuAksesori)
                        <hr class="my-5">
                        <label for="accessoryUse" class="block font-semibold mb-3">Penggunaan</label>
                        <select id="accessoryUse" class="w-full border border-gray-300 rounded p-2 text-sm">
                            <option value="all">Semua tipe</option>
                            <option>Gaming</option>
                            <option>Silent</option>
                            <option>Normal</option>
                        </select>
                    @endif

                    <hr class="my-5">
                    <h4 class="font-semibold mb-3">Ketersediaan</h4>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" data-available-only class="accent-red-700">
                        Stok tersedia saja
                    </label>

                    <hr class="my-5">
                    <label for="sortPrice-{{ $jenis }}" class="block font-semibold mb-3">Urutkan Harga</label>
                    <select id="sortPrice-{{ $jenis }}" class="w-full border border-gray-300 rounded p-2 text-sm">
                        <option value="default">Terbaru</option>
                        <option value="asc" @selected(!$menuAksesori)>Termurah</option>
                        <option value="desc">Termahal</option>
                    </select>
                </div>
            </aside>

            <div class="min-w-0">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                    <div>
                        <h2 id="judulKatalog-{{ $jenis }}" class="text-2xl font-bold">Katalog {{ $namaKatalog }}</h2>
                        <p class="text-sm text-gray-500">
                            Pilih {{ strtolower($namaKatalog) }} yang sesuai dengan kebutuhan Anda.
                        </p>
                    </div>
                    <span role="status" class="text-sm text-gray-500">
                        {{ $daftarProduk->count() }} {{ strtolower($namaKatalog) }} ditemukan
                    </span>
                </div>

                <div data-grid class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($daftarProduk as $produk)
                        @include('katalog.kartu-produk')
                    @endforeach
                </div>

                <div data-empty class="bg-white border border-gray-300 rounded-md py-12 text-center" hidden>
                    <i class="fa-solid fa-box-open text-4xl text-gray-400 mb-4" aria-hidden="true"></i>
                    <p class="font-semibold">Tidak ada {{ strtolower($namaKatalog) }} yang ditemukan.</p>
                    <p class="text-sm text-gray-500 mt-1">Coba gunakan kata kunci atau filter lainnya.</p>
                </div>
            </div>
        </section>
        </div>
        @endforeach
        </div>

        @include('katalog.profil')
        @include('katalog.kontak')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-300 mt-8">

        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-wrap justify-between gap-5 text-sm">

            <div>

                <h3 class="font-bold text-lg">

                    TechLaptop <span class="text-red-700">Store</span>

                </h3>

                <p class="text-gray-500 mt-1">
                    Pusat Penjualan Laptop dan Aksesori
                </p>

            </div>

            <nav aria-label="Katalog di bagian bawah" class="text-gray-600">
                <h3 class="font-semibold text-gray-900 mb-2">Katalog</h3>
                <div class="flex flex-wrap gap-x-4 gap-y-2">
                    <button type="button" data-open-catalog="laptop" class="hover:text-red-700">Laptop</button>
                    @foreach($kategoriAksesori as $key => $nama)
                        <button type="button" data-open-catalog="aksesori" data-category="{{ $key }}"
                                class="hover:text-red-700">{{ $nama }}</button>
                    @endforeach
                </div>
            </nav>

            <div class="text-gray-600">

                <p>Jam Operasional</p>

                <p>{{ $jamOperasional }}</p>

            </div>

            <div class="text-gray-600">

                <p>Hubungi Kami</p>

                <button type="button" data-dashboard="kontak" class="hover:text-red-700">{{ $nomorAdmin }}</button>

            </div>

        </div>

        <div class="border-t border-gray-200 text-center text-xs text-gray-500 py-4">

            &copy; {{ date('Y') }} TechLaptop Store

        </div>

    </footer>

    <!-- Modal Detail -->
    <dialog id="detailModal"
            class="w-[calc(100%-2rem)] max-w-lg max-h-[90vh] overflow-y-auto bg-white rounded-md border border-gray-300 p-0">

        <div class="bg-gray-200 px-5 py-4 flex justify-between items-center border-b">

            <h3 class="font-bold text-lg">
                Detail Produk
            </h3>

            <button type="button"
                    onclick="document.getElementById('detailModal').close()"
                    aria-label="Tutup">

                <i class="fa-solid fa-xmark text-xl"></i>

            </button>

        </div>

        <div class="p-5 space-y-4">

            <img id="modalImage" class="w-full h-48 object-contain" alt="">

            <div>

                <p id="modalBrand"
                   class="text-sm font-semibold text-red-700"></p>

                <h2 id="modalTitle"
                    class="text-xl font-bold"></h2>

            </div>

            <div class="bg-gray-50 p-4 border rounded">

                <h4 class="font-semibold mb-2">
                    Spesifikasi
                </h4>

                <p id="modalSpecs"
                   class="text-sm text-gray-600 whitespace-pre-line"></p>

            </div>

            <div class="bg-gray-100 p-4 rounded">

                <p class="text-sm text-gray-500">
                    Harga
                </p>

                <p id="modalPrice"
                   class="text-2xl font-bold text-red-700"></p>

                <p id="modalStock"
                   class="text-sm mt-2"></p>

            </div>

            <div class="flex gap-3">

                <button type="button"
                        onclick="document.getElementById('detailModal').close()"
                        class="flex-1 border border-gray-300 rounded py-2.5">

                    Tutup

                </button>

                <a id="modalWaLink"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex-1 bg-red-700 hover:bg-red-800 text-white text-center rounded py-2.5">

                    <i class="fa-brands fa-whatsapp mr-1"></i>

                    Hubungi Admin

                </a>

            </div>

        </div>

    </dialog>

    <script>

        function initProdukTerbaru(panel) {
            const banner = panel.querySelector('[data-banner]');
            const controls = banner?.querySelector('[data-controls]');
            if (!controls) return;

            const slides = Array.from(banner.querySelectorAll('[data-slide]'));
            const dots = Array.from(controls.querySelectorAll('[data-dot]'));
            const play = controls.querySelector('[data-play]');
            let index = 0;
            let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let timer;

            function show(offset) {
                slides[index].hidden = true;
                dots[index].setAttribute('aria-current', 'false');
                index = (index + offset + slides.length) % slides.length;
                slides[index].hidden = false;
                dots[index].setAttribute('aria-current', 'true');
            }

            function updateTimer() {
                clearInterval(timer);
                play.textContent = paused ? 'Putar' : 'Jeda';
                if (!paused && !document.hidden && !panel.hidden && !catalogPage.hidden) {
                    timer = setInterval(() => show(1), 5000);
                }
            }

            function move(offset) {
                show(offset);
                updateTimer();
            }

            controls.querySelector('[data-prev]').addEventListener('click', () => move(-1));
            controls.querySelector('[data-next]').addEventListener('click', () => move(1));
            dots.forEach((dot, target) => {
                dot.addEventListener('click', () => move(target - index));
            });
            banner.addEventListener('keydown', event => {
                if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
                event.preventDefault();
                move(event.key === 'ArrowRight' ? 1 : -1);
            });

            let touchStart;
            banner.addEventListener('touchstart', event => {
                touchStart = event.touches.length === 1 && event.target.closest('[data-slide]')
                    ? event.touches[0] : null;
                if (touchStart) clearInterval(timer);
                else updateTimer();
            }, { passive: true });
            banner.addEventListener('touchend', event => {
                if (!touchStart) return;
                const end = event.changedTouches[0];
                const dx = end.clientX - touchStart.clientX;
                const dy = end.clientY - touchStart.clientY;
                touchStart = null;
                if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy)) {
                    show(dx < 0 ? 1 : -1);
                }
                updateTimer();
            }, { passive: true });
            banner.addEventListener('touchcancel', () => {
                touchStart = null;
                updateTimer();
            });
            play.addEventListener('click', () => {
                paused = !paused;
                updateTimer();
            });
            document.addEventListener('visibilitychange', updateTimer);
            controls.hidden = false;
            return updateTimer;
        }

        const catalogPage = document.getElementById('katalog');
        const catalogNav = document.getElementById('pilihanKatalog');
        const navigation = document.querySelectorAll('[data-dashboard-nav] button');
        const search = document.getElementById('searchInput');
        const menus = document.querySelectorAll('[data-menu-katalog]');
        const panels = Array.from(document.querySelectorAll('[data-panel]'));
        const timers = panels.map(initProdukTerbaru);
        let current;

        function initCatalog(panel) {
            const type = panel.dataset.panel;
            const catalog = panel.querySelector('[data-products]');
            const grid = catalog.querySelector('[data-grid]');
            const cards = Array.from(grid.querySelectorAll('.product-card'));
            const availableOnly = catalog.querySelector('[data-available-only]');
            const accessoryUse = catalog.querySelector('#accessoryUse');
            const sortPrice = catalog.querySelector('#sortPrice-' + type);
            const count = catalog.querySelector('[role="status"]');
            const empty = catalog.querySelector('[data-empty]');
            const filterButtons = Array.from(catalog.querySelectorAll('[data-filter]'));
            const isAccessory = type === 'aksesori';
            let activeFilter = 'all';

            function filterProducts() {
                const keyword = search.value.trim().toLowerCase();
                let total = 0;
                cards.forEach(card => {
                    const product = card.dataset;
                    const key = isAccessory ? product.category : product.brand;
                    const matchesFilter = activeFilter === 'all' || key === activeFilter
                        || (!isAccessory && activeFilter === 'apple' && key === 'macbook');
                    const matchUse = !accessoryUse || accessoryUse.value === 'all' || product.usage === accessoryUse.value;
                    const inStock = !availableOnly.checked || Number(product.stock) > 0;
                    card.hidden = !(matchesFilter && matchUse && inStock
                        && product.search.toLowerCase().includes(keyword));
                    if (!card.hidden) total++;
                });
                count.textContent = total + ' ' + type + ' ditemukan';
                empty.hidden = total > 0;
            }

            function selectFilter(value) {
                activeFilter = value;
                filterButtons.forEach(button => {
                    button.setAttribute('aria-pressed', String(button.dataset.filter === value));
                });
                history.replaceState({ ...history.state, katalog: type, filter: value }, '');
                filterProducts();
            }

            function sortProducts() {
                const sorted = [...cards].sort((a, b) => {
                    if (sortPrice.value === 'asc') return Number(a.dataset.price) - Number(b.dataset.price);
                    if (sortPrice.value === 'desc') return Number(b.dataset.price) - Number(a.dataset.price);
                    return Number(a.dataset.order) - Number(b.dataset.order);
                });
                sorted.forEach(card => grid.appendChild(card));
            }

            filterButtons.forEach(button => {
                button.addEventListener('click', () => selectFilter(button.dataset.filter));
            });
            availableOnly.addEventListener('change', filterProducts);
            accessoryUse?.addEventListener('change', filterProducts);
            sortPrice.addEventListener('change', sortProducts);
            panel.querySelector('[data-scroll-products]').addEventListener('click', () => catalog.scrollIntoView());

            function reset(filter) {
                availableOnly.checked = false;
                if (accessoryUse) accessoryUse.value = 'all';
                sortPrice.value = isAccessory ? 'default' : 'asc';
                sortProducts();
                const selected = filterButtons.find(button => button.dataset.filter === filter);
                selectFilter(selected?.dataset.filter ?? 'all');
            }

            return { catalog, reset, filterProducts };
        }

        const catalogs = new Map(panels.map(panel => [panel.dataset.panel, initCatalog(panel)]));

        function showPage(page) {
            navigation.forEach(button => {
                const active = button.dataset.dashboard === page;
                button.setAttribute('aria-pressed', String(active));
                document.getElementById(button.dataset.dashboard).hidden = !active;
                if (active) document.title = 'TechLaptop Store - ' + button.textContent.trim();
            });
            catalogNav.hidden = catalogPage.hidden;
            timers.forEach(update => update?.());
            if (!catalogPage.hidden) {
                document.title += ' ' + (current === catalogs.get('aksesori') ? 'Aksesori' : 'Laptop');
            }
            history.replaceState({ ...history.state, dashboard: page }, '');
        }

        function showCatalog(type, filter = 'all') {
            current = catalogs.get(type);
            menus.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.menuKatalog === type)));
            panels.forEach(panel => { panel.hidden = panel.dataset.panel !== type; });
            showPage('katalog');
            search.value = '';
            search.placeholder = 'Cari ' + type + ', merek, atau spesifikasi...';
            current.reset(filter);
        }

        function cariProduk() {
            if (catalogPage.hidden) showPage('katalog');
            current.filterProducts();
            current.catalog.scrollIntoView();
        }

        function openDetailModal(button) {

            const data = button.dataset;

            const productImage = button.closest('.product-card').querySelector('img');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = productImage.src;
            modalImage.alt = productImage.alt;

            document.getElementById('modalTitle').textContent = data.title;

            document.getElementById('modalBrand').textContent = data.brand;

            document.getElementById('modalSpecs').textContent = data.specs;

            document.getElementById('modalPrice').textContent = data.price;

            document.getElementById('modalStock').textContent =
                'Stok: ' + data.stock + ' Unit';

            const waLink = document.getElementById('modalWaLink');

            waLink.href = data.wa;

            waLink.hidden = data.stock === '0';

            document.getElementById('detailModal').showModal();

        }

        menus.forEach(button => {
            button.addEventListener('click', () => showCatalog(button.dataset.menuKatalog));
        });
        document.querySelectorAll('[data-open-catalog]').forEach(button => {
            button.addEventListener('click', () => {
                showCatalog(button.dataset.openCatalog, button.dataset.category);
                current.catalog.scrollIntoView();
            });
        });
        document.querySelectorAll('[data-dashboard]').forEach(button => {
            button.addEventListener('click', () => {
                showPage(button.dataset.dashboard);
                window.scrollTo(0, 0);
            });
        });

        const message = document.getElementById('pesanAdmin');
        message.addEventListener('input', () => message.setCustomValidity(''));
        document.getElementById('formKontak').addEventListener('submit', event => {
            const body = message.value.trim();
            if (!body) {
                event.preventDefault();
                message.setCustomValidity('Tulis pertanyaan Anda terlebih dahulu.');
                message.reportValidity();
                return;
            }
            const topic = document.getElementById('topik').value;
            document.getElementById('teksWhatsApp').value =
                'Halo Admin TechLaptop Store, saya ingin bertanya tentang ' + topic.toLowerCase() + '.\n\n' + body;
        });

        search.addEventListener('input', () => {
            if (catalogPage.hidden) showPage('katalog');
            current.filterProducts();
        });
        search.addEventListener('keydown', event => {
            if (event.key === 'Enter') cariProduk();
        });

        // Buka tautan lama sekali, lalu simpan pilihan di riwayat tab tanpa mengubah alamat katalog.
        const url = new URL(location.href);
        const lastPage = history.state?.dashboard;
        const requested = url.searchParams.get('katalog') ?? history.state?.katalog;
        const filter = url.searchParams.get('kategori') ?? history.state?.filter;
        if (url.searchParams.has('katalog') || url.searchParams.has('kategori') ||
            ['#aksesori', '#katalog-produk'].includes(url.hash)) {
            history.replaceState(history.state, '', url.pathname);
        }
        showCatalog(requested === 'aksesori' || url.hash === '#aksesori' ? 'aksesori' : 'laptop', filter);
        if (lastPage === 'profil' || lastPage === 'kontak') showPage(lastPage);

    </script>

</body>
</html>
