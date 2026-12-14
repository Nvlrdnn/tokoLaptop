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

        [data-accessory-filter][aria-pressed="true"],
        .brand-btn.active {
            background: #b91c1c;
            color: white;
        }

        .brand-btn:not(.active):hover {
            background: #f3f4f6;
        }

        #produkTerbaru [data-slide] { touch-action: pan-y pinch-zoom; }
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
            #produkTerbaru [data-slide]:not([hidden]) { animation: produk-masuk .35s ease-out; }
            @keyframes produk-masuk {
                from { opacity: 0; transform: translateX(8px); }
                to { opacity: 1; transform: translateX(0); }
            }
        }
        #aksesori [aria-pressed="true"] {
            color: white;
            background: #b91c1c;
            border-color: #b91c1c;
        }
    </style>

</head>

<body class="bg-gray-100 text-gray-800 font-sans min-h-screen flex flex-col">

    @php
        $kategoriAksesori = [
            'mouse' => 'Mouse', 'keyboard' => 'Keyboard', 'mousepad' => 'Mousepad',
            'headphone' => 'Headphone', 'webcam' => 'Webcam', 'kursi gaming' => 'Kursi Gaming',
        ];
        // Nama produk => kategori, harga contoh, ringkasan, penggunaan.
        $contohAksesori = [
            'Logitech C270 HD' => ['webcam', 329000, 'HD 720p 30 fps • Koreksi cahaya otomatis • Praktis untuk kelas daring dan panggilan video.', 'Normal'],
            'Razer Iskur V2 X' => ['kursi gaming', 4999000, 'Penyangga pinggang terintegrasi • Dudukan lebar • Sandaran lengan bisa disesuaikan.', 'Gaming'],
            'ASUS Webcam C3' => ['webcam', 749000, 'Full HD 1080p • Mikrofon peredam bising • Kamera bisa diputar 360° untuk rapat tim.', 'Silent'],
            'IKEA MATCHSPEL' => ['kursi gaming', 2799000, 'Sandaran jaring • Tinggi kursi dan penopang kepala bisa diatur untuk bekerja dan bermain.', 'Normal'],
            'Razer Kiyo V2 X' => ['webcam', 1799000, 'Video 1440p 60 fps • Fokus otomatis • Gerakan terlihat mulus saat siaran langsung.', 'Gaming'],
            'MSI MAG CH120 X' => ['kursi gaming', 3899000, 'Roda PU senyap • Rangka baja • Sandaran lengan 4D untuk menyesuaikan posisi bermain.', 'Silent'],
            'Creative Live! Cam Sync V3' => ['webcam', 899000, 'Resolusi 2K QHD • Zoom digital 4× • Atur tampilan wajah tanpa menggeser kamera.', 'Normal'],
            'ASUS ROG Chariot Core' => ['kursi gaming', 6499000, 'Sandaran hingga 155° • Bantalan pinggang busa memori • Sandaran lengan 4D.', 'Gaming'],
            'Elgato Facecam MK.2' => ['webcam', 2499000, 'Full HD 1080p 60 fps • HDR • Penutup lensa bawaan untuk privasi setelah streaming.', 'Gaming'],
            'COUGAR Armor One' => ['kursi gaming', 3199000, 'Sandaran hingga 180° • Bantal kepala dan pinggang • Atur kemiringan untuk beristirahat.', 'Gaming'],
            'Razer DeathAdder Essential' => ['mouse', 299000, 'Sensor optik 6.400 DPI • 5 tombol • Bentuk ergonomis untuk tangan kanan.', 'Gaming'],
            'ASUS Marshmallow KW100' => ['keyboard', 699000, 'Tombol senyap • Bluetooth • Beralih di antara tiga perangkat tanpa ganti keyboard.', 'Silent'],
            'Logitech Desk Mat Studio Series' => ['mousepad', 349000, 'Permukaan kain halus • Alas antiselip • Lapisan tahan percikan untuk meja kerja.', 'Normal'],
            'Soundcore Q20i' => ['headphone', 649000, 'Peredam bising aktif hibrida • Bluetooth • Dengarkan musik hingga 40 jam dengan ANC.', 'Silent'],
            'ASUS Marshmallow MD100' => ['mouse', 429000, 'Klik senyap • Bluetooth dan USB 2,4 GHz • Desain tipis untuk dibawa ke kampus.', 'Silent'],
            'Keychron K2 Ultra 8K' => ['keyboard', 2199000, 'Keyboard mekanis 75% • Polling rate hingga 8.000 Hz • Lebih banyak ruang untuk mouse.', 'Gaming'],
            'Razer Gigantus V2 Medium' => ['mousepad', 199000, 'Kain tenun mikro • Alas karet • Ukuran 360 × 275 mm untuk kontrol mouse yang presisi.', 'Gaming'],
            'Logitech H151' => ['headphone', 229000, 'Audio stereo • Jack 3,5 mm • Atur volume dan mikrofon lewat tombol di kabel.', 'Normal'],
            'Xiaomi Wireless Mouse Lite 2' => ['mouse', 129000, 'Koneksi nirkabel 2,4 GHz • Bentuk ringkas • Praktis untuk belajar dan bekerja.', 'Normal'],
            'SteelSeries Apex 3' => ['keyboard', 999000, 'Tombol gaming rendah suara • RGB 10 zona • Sandaran tangan magnetis.', 'Gaming'],
            'IKEA SUSIG' => ['mousepad', 249000, 'Alas meja dari gabus • Membantu meredam suara ketikan dan melindungi permukaan meja.', 'Silent'],
            'Razer BlackShark V2 X' => ['headphone', 699000, 'Driver 50 mm • Mikrofon terarah • Bantalan empuk untuk sesi bermain yang panjang.', 'Gaming'],
            'SteelSeries Rival 3 Wireless' => ['mouse', 749000, 'Sensor TrueMove Air • Bluetooth dan 2,4 GHz • Bisa dipakai untuk main dan kerja.', 'Gaming'],
            'Logitech Wave Keys' => ['keyboard', 1099000, 'Bentuk bergelombang • Sandaran tangan empuk • Posisi mengetik lebih alami.', 'Normal'],
            'ASUS TUF Gaming P1' => ['mousepad', 159000, 'Permukaan kain tahan air • Tepi dijahit • Alas karet menjaga posisi saat bermain.', 'Gaming'],
            'Sennheiser HD 560S' => ['headphone', 2999000, 'Desain terbuka • Koneksi kabel • Suara natural untuk menikmati detail musik di rumah.', 'Normal'],
            'Logitech M196' => ['mouse', 149000, 'Bluetooth tanpa dongle • Bentuk simetris • Nyaman untuk pengguna tangan kanan dan kiri.', 'Normal'],
            'Razer Ornata V3 X' => ['keyboard', 649000, 'Tombol membran senyap • Profil rendah • Sandaran tangan dan pencahayaan RGB.', 'Silent'],
            'Keychron Desk Mat' => ['mousepad', 399000, 'Alas lebar untuk keyboard dan mouse • Permukaan halus dengan dasar karet antiselip.', 'Normal'],
            'SteelSeries Arctis Nova 1' => ['headphone', 1099000, 'Mikrofon tarik • Jack 3,5 mm • Bantalan ringan untuk bermain di PC dan konsol.', 'Gaming'],
        ];

        // Gudang berkategori hanya menampilkan produk yang tersedia. Data contoh untuk versi tanpa kategori.
        $gunakanContoh = !$laptops->contains(fn ($item) => isset($item->kategori));
        [$aksesori, $laptops] = $laptops->toBase()->partition(fn ($item) =>
            isset($kategoriAksesori[$item->kategori ?? '']) || ($item->kategori ?? '') === 'headset'
            || isset($contohAksesori[$item->nama_laptop])
        );
        foreach (($gunakanContoh ? $contohAksesori : []) as $nama => [$jenis, $harga, $deskripsi]) {
            if (!$aksesori->contains('nama_laptop', $nama)) {
                $aksesori->push((object) [
                    'nama_laptop' => $nama,
                    'kategori' => $jenis,
                    'harga' => $harga,
                    'spesifikasi' => $deskripsi,
                    'stok' => null,
                ]);
            }
        }
    @endphp

    <!-- Informasi Toko -->
    <div class="bg-red-700 text-white text-xs py-2">

        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-between gap-2">

            <span>
                <i class="fa-solid fa-shield-halved mr-1"></i>
                Garansi Resmi
            </span>

            <span>
                <i class="fa-brands fa-whatsapp mr-1"></i>
                Hubungi Kami: 0812-3456-7890
            </span>

        </div>

    </div>

    <!-- Navbar -->
    <header class="bg-white border-b border-gray-300">

        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-5">

            <!-- Logo -->
            <a href="{{ route('katalog.index') }}"
               class="flex items-center gap-3">

                <i class="fa-solid fa-laptop text-4xl text-red-700"></i>

                <div>

                    <h1 class="text-2xl font-bold text-gray-900">
                        TechLaptop<span class="text-red-700"> Store</span>
                    </h1>

                    <p class="text-xs text-gray-500">
                        Laptop dan Aksesori
                    </p>

                </div>

            </a>

            <!-- Pencarian -->
            <div class="flex flex-1 min-w-[220px] max-w-xl order-3 md:order-none">

                <input type="search"
                       id="searchInput"
                       placeholder="Cari laptop, aksesori, atau spesifikasi..."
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
                    <div class="flex items-center gap-3">
                        @if(auth()->user()->role === 'pelanggan' && Route::has('pesanan.history'))
                            <a href="{{ route('pesanan.history') }}" class="text-sm font-medium text-red-700 hover:underline">Pesanan Saya</a>
                        @elseif(in_array(auth()->user()->role, ['kasir', 'admin_gudang', 'bos'], true))
                            <a href="{{ route(auth()->user()->role === 'kasir' ? 'transaksi.index' : 'gudang.index') }}"
                               class="text-sm font-medium text-red-700 hover:underline">
                                Dashboard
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
                @elseif(Route::has('register'))
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-700" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        Login
                    </a>
                @endauth

            </div>

        </div>

        <!-- Menu Merek -->
        <div class="border-t border-gray-200">

            <nav class="max-w-7xl mx-auto px-4 flex flex-wrap text-sm font-medium">

                <a href="#katalog-produk"
                   onclick="resetKatalog()"
                   class="bg-red-700 text-white px-5 py-3">

                    <i class="fa-solid fa-list mr-2"></i>
                    Semua Produk

                </a>

                <a href="#aksesori" data-accessory-link="all"
                   class="px-5 py-3 hover:bg-gray-100 hover:text-red-700">
                    <i class="fa-solid fa-headphones mr-1" aria-hidden="true"></i> Aksesori
                </a>

                @foreach(['ASUS', 'Lenovo', 'Acer', 'HP', 'Apple', 'MSI', 'Dell'] as $brand)

                    <a href="#katalog-produk"
                       data-nav-brand="{{ strtolower($brand) }}"
                       class="px-5 py-3 hover:bg-gray-100 hover:text-red-700">

                        {{ $brand }}

                    </a>

                @endforeach

            </nav>

        </div>

    </header>

    <main class="max-w-7xl mx-auto px-4 py-6 w-full flex-1">

        <!-- Banner -->
        <section class="bg-white border border-gray-300 rounded-md mb-6 overflow-hidden">

            <div class="flex flex-col md:flex-row items-center">

                <div class="flex-1 p-7 md:p-10">

                    <p class="text-sm text-red-700 font-semibold mb-3">
                        TECHLAPTOP STORE
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-3">

                        Laptop untuk Kerja,<br>
                        Kuliah, dan Gaming

                    </h2>

                    <p class="text-gray-600 text-sm max-w-md mb-6">

                        Temukan laptop sesuai kebutuhan Anda dengan informasi
                        spesifikasi, harga, dan stok yang tersedia.

                    </p>

                    <a href="#katalog-produk"
                       class="inline-flex bg-red-700 hover:bg-red-800 text-white px-5 py-3 rounded text-sm font-semibold">

                        Lihat Produk

                        <i class="fa-solid fa-arrow-right ml-2"></i>

                    </a>

                </div>

                @php
                    $produkTerbaru = $laptops->take(5)->values();
                @endphp
                @if($produkTerbaru->isNotEmpty())
                    <section id="produkTerbaru" aria-label="Produk terbaru"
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

        <!-- Katalog -->
        <section id="katalog-produk"
                 class="grid grid-cols-1 lg:grid-cols-[220px_minmax(0,1fr)] gap-5">

            <!-- Sidebar Filter -->
            <aside class="bg-white border border-gray-300 rounded-md h-fit">

                <h3 class="bg-gray-200 px-4 py-3 font-bold border-b">

                    <i class="fa-solid fa-filter mr-2"></i>
                    Filter Produk

                </h3>

                <div class="p-4">

                    <h4 class="font-semibold mb-3">
                        Merek Laptop
                    </h4>

                    <div id="brandFilters"
                         class="space-y-1 text-sm">

                        <button type="button"
                                data-brand-filter="all"
                                class="brand-btn active text-left w-full px-3 py-2 rounded">

                            Semua Merek

                        </button>

                        @foreach(['ASUS', 'Lenovo', 'Acer', 'HP', 'Apple', 'MSI', 'Dell'] as $brand)

                            <button type="button"
                                    data-brand-filter="{{ strtolower($brand) }}"
                                    class="brand-btn text-left w-full px-3 py-2 rounded">

                                {{ $brand }}

                            </button>

                        @endforeach

                    </div>

                    <hr class="my-5">

                    <h4 class="font-semibold mb-3">
                        Ketersediaan
                    </h4>

                    <label class="flex items-center gap-2 text-sm cursor-pointer">

                        <input type="checkbox"
                               id="availableOnly"
                               class="accent-red-700">

                        Stok tersedia saja

                    </label>

                    <hr class="my-5">

                    <h4 class="font-semibold mb-3">
                        Urutkan Harga
                    </h4>

                    <select id="sortPrice"
                            class="w-full border border-gray-300 rounded p-2 text-sm">

                        <option value="default">Default</option>

                        <option value="asc">Termurah</option>

                        <option value="desc">Termahal</option>

                    </select>

                </div>

            </aside>

            <!-- Produk -->
            <div>

                <div class="flex flex-wrap justify-between items-center gap-2 mb-4">

                    <div>

                        <h2 class="text-2xl font-bold">
                            Katalog Laptop
                        </h2>

                        <p class="text-sm text-gray-500">
                            Pilih laptop yang sesuai dengan kebutuhan Anda.
                        </p>

                    </div>

                    <span id="productCount"
                          class="text-sm text-gray-500"></span>

                </div>

                <div id="laptopGrid"
                     class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    @foreach($laptops as $produk)
                        @include('katalog.kartu-produk')
                    @endforeach
                </div>

                <div id="emptyCatalog"
                     class="bg-white border border-gray-300 rounded-md py-12 text-center"
                     hidden>

                    <i class="fa-solid fa-box-open text-4xl text-gray-400 mb-4"></i>

                    <p class="font-semibold">
                        Tidak ada laptop yang ditemukan.
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Coba gunakan kata kunci atau filter lainnya.
                    </p>

                </div>

            </div>

        </section>

        <section id="aksesori" class="mt-10 pt-6 border-t border-gray-300 scroll-mt-4" aria-labelledby="judulAksesori">
            <div class="flex flex-wrap gap-4 items-center justify-between mb-5">
                <div>
                    <h2 id="judulAksesori" class="text-2xl font-bold text-gray-900">Katalog Aksesori</h2>
                    <p id="accessoryCount" class="text-sm text-gray-600" role="status">{{ $aksesori->count() }} aksesori ditemukan</p>
                </div>
                <div class="flex flex-wrap gap-2 text-sm" role="group" aria-label="Kategori aksesori">
                    @foreach(['all' => 'Semua'] + $kategoriAksesori as $key => $nama)
                        <button type="button" data-accessory-filter="{{ $key }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                class="rounded-full px-4 py-2 font-medium bg-white border border-gray-300 hover:border-red-700">
                            {{ $nama }}
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 mb-4 text-sm">
                <label for="accessoryUse" class="font-medium text-gray-700">Penggunaan</label>
                <select id="accessoryUse" class="rounded-md border border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-red-700">
                    <option value="all">Semua tipe</option>
                    <option>Gaming</option>
                    <option>Silent</option>
                    <option>Normal</option>
                </select>
            </div>
            <div id="accessoryGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($aksesori as $produk)
                    @include('katalog.kartu-produk')
                @endforeach
            </div>
            <p id="emptyAccessories" hidden class="text-center py-10 bg-white border rounded-md text-gray-600">
                Tidak ada aksesori yang cocok.
            </p>
        </section>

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
                    <a href="#katalog-produk" onclick="resetKatalog()" class="hover:text-red-700">Laptop</a>
                    @foreach($kategoriAksesori as $key => $nama)
                        <a href="#aksesori" data-accessory-link="{{ $key }}" class="hover:text-red-700">{{ $nama }}</a>
                    @endforeach
                </div>
            </nav>

            <div class="text-gray-600">

                <p>Jam Operasional</p>

                <p>Setiap Hari, 09.00 - 21.00 WIB</p>

            </div>

            <div class="text-gray-600">

                <p>Hubungi Kami</p>

                <p>0812-3456-7890</p>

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

                    Pesan Sekarang

                </a>

            </div>

        </div>

    </dialog>

    <script>

        let currentBrand = 'all';

        function initProdukTerbaru() {
            const banner = document.getElementById('produkTerbaru');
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
                if (!paused && !document.hidden) {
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
            updateTimer();
        }

        initProdukTerbaru();

        const grid = document.getElementById('laptopGrid');

        const cards = Array.from(
            grid.querySelectorAll('.product-card')
        );

        function filterByBrand(brand) {

            currentBrand = brand;

            document.querySelectorAll('.brand-btn').forEach(button => {

                button.classList.toggle(
                    'active',
                    button.dataset.brandFilter === brand
                );

            });

            filterProducts();

        }

        const search = document.getElementById('searchInput');
        const accessoryGrid = document.getElementById('accessoryGrid');
        const accessories = Array.from(accessoryGrid.querySelectorAll('.product-card'));
        const categoryButtons = document.querySelectorAll('[data-accessory-filter]');
        const accessoryUse = document.getElementById('accessoryUse');
        accessoryUse.addEventListener('change', filterProducts);
        let category = 'all';

        function filterProducts() {
            const keyword = search.value.trim().toLowerCase();
            const availableOnly = document.getElementById('availableOnly').checked;
            const matches = card => card.dataset.search.toLowerCase().includes(keyword)
                && (!availableOnly || Number(card.dataset.stock) > 0);

            let laptopCount = 0;
            cards.forEach(card => {
                const brand = card.dataset.brand;
                const matchBrand = currentBrand === 'all' || currentBrand === brand
                    || (currentBrand === 'apple' && brand === 'macbook');
                card.hidden = !(matches(card) && matchBrand);
                if (!card.hidden) laptopCount++;
            });

            let accessoryCount = 0;
            accessories.forEach(card => {
                const matchCategory = category === 'all' || card.dataset.category === category;
                const matchUse = accessoryUse.value === 'all' || card.dataset.usage === accessoryUse.value;
                card.hidden = !(matches(card) && matchCategory && matchUse);
                if (!card.hidden) accessoryCount++;
            });

            document.getElementById('productCount').textContent = laptopCount + ' laptop ditemukan';
            document.getElementById('emptyCatalog').hidden = laptopCount > 0;
            document.getElementById('accessoryCount').textContent = accessoryCount + ' aksesori ditemukan';
            document.getElementById('emptyAccessories').hidden = accessoryCount > 0;
        }

        function pilihKategori(key) {
            category = key;
            categoryButtons.forEach(button => {
                button.setAttribute('aria-pressed', String(button.dataset.accessoryFilter === key));
            });
            filterProducts();
        }

        function resetKatalog() {
            accessoryUse.value = 'all';
            search.value = '';
            pilihKategori('all');
            filterByBrand('all');
        }

        function cariProduk() {
            filterProducts();
            const onlyAccessories = !cards.some(card => !card.hidden) && accessories.some(card => !card.hidden);
            document.getElementById(onlyAccessories ? 'aksesori' : 'katalog-produk').scrollIntoView();
        }

        categoryButtons.forEach(button => {
            button.addEventListener('click', () => pilihKategori(button.dataset.accessoryFilter));
        });

        document.querySelectorAll('[data-accessory-link]').forEach(link => {
            link.addEventListener('click', () => {
                search.value = '';
                accessoryUse.value = 'all';
                pilihKategori(link.dataset.accessoryLink);
            });
        });

        search.addEventListener('keydown', event => {
            if (event.key === 'Enter') cariProduk();
        });

        function sortProducts() {
            const sort = document.getElementById('sortPrice').value;
            for (const [container, products] of [[grid, cards], [accessoryGrid, accessories]]) {
                const sorted = [...products].sort((a, b) => {
                    if (sort === 'asc') return Number(a.dataset.price) - Number(b.dataset.price);
                    if (sort === 'desc') return Number(b.dataset.price) - Number(a.dataset.price);
                    return Number(a.dataset.order) - Number(b.dataset.order);
                });
                sorted.forEach(card => container.appendChild(card));
            }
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
                data.stock ? 'Stok: ' + data.stock + ' Unit' : 'Hubungi admin untuk cek stok.';

            const waLink = document.getElementById('modalWaLink');

            waLink.href = data.wa;

            waLink.hidden = data.stock === '0';

            document.getElementById('detailModal').showModal();

        }

        document.querySelectorAll('[data-brand-filter]').forEach(button => {

            button.addEventListener('click', () => {
                filterByBrand(button.dataset.brandFilter);
            });

        });

        document.querySelectorAll('[data-nav-brand]').forEach(link => {

            link.addEventListener('click', () => {
                filterByBrand(link.dataset.navBrand);
            });

        });

        search.addEventListener('input', () => {
            accessoryUse.value = 'all';
            pilihKategori('all');
            filterByBrand('all');
        });

        document.getElementById('availableOnly')
            .addEventListener('change', filterProducts);

        document.getElementById('sortPrice')
            .addEventListener('change', sortProducts);

        filterProducts();

    </script>

</body>
</html>
