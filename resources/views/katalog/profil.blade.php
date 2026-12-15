<section id="profil" aria-labelledby="judulProfil" hidden>
    <div class="overflow-hidden rounded-md border border-gray-300 bg-white">
        <div class="grid items-center md:grid-cols-2">
            <div class="px-6 pt-8 md:py-12 md:pl-10 lg:pl-14">
                <p class="text-sm font-semibold uppercase tracking-wide text-red-700">Profil Toko</p>
                <h2 id="judulProfil" class="mt-3 text-3xl font-bold text-gray-900 lg:text-4xl">
                    TechLaptop <span class="text-red-700">Store</span>
                </h2>
                <p class="mt-4 max-w-lg leading-7 text-gray-600">
                    Kami menyediakan laptop dan aksesori untuk belajar, bekerja, dan bermain game.
                    Bandingkan spesifikasi, harga, dan stok di katalog, atau hubungi admin untuk
                    memilih perangkat yang sesuai dengan kebutuhan dan anggaran Anda.
                </p>
                <div class="mt-6 flex flex-wrap gap-3 text-sm font-semibold">
                    <button type="button" data-dashboard="katalog"
                            class="rounded bg-red-700 px-5 py-3 text-white hover:bg-red-800">
                        Lihat Katalog <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-dashboard="kontak"
                            class="rounded border border-gray-300 px-5 py-3 hover:bg-gray-50">
                        Kontak Admin
                    </button>
                </div>
            </div>
            <div class="p-7 md:p-10">
                @php
                    $unggulan = $laptop->firstWhere('nama_laptop', 'Apple MacBook Air M4 13-inch')
                        ?? $laptop->first() ?? $aksesori->first();
                @endphp
                @if($unggulan)
                    <img src="{{ $unggulan->gambar_url }}" alt="{{ $unggulan->nama_laptop }}"
                         loading="lazy" class="mx-auto h-48 w-full object-contain md:h-72">
                @else
                    <i class="fa-solid fa-store block text-center text-8xl text-red-700" aria-hidden="true"></i>
                @endif
            </div>
        </div>
        <div class="grid divide-y divide-gray-200 border-t bg-gray-50 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            @foreach($katalog as $jenis => $daftar)
                <button type="button" data-open-catalog="{{ $jenis }}"
                        class="flex items-center gap-4 px-6 py-5 text-left hover:bg-red-50 md:px-8">
                    <i class="fa-solid {{ $jenis === 'laptop' ? 'fa-laptop' : 'fa-headphones' }} w-7 text-xl text-red-700" aria-hidden="true"></i>
                    <span>
                        <span class="block font-semibold">Katalog {{ ucfirst($jenis) }}</span>
                        <span class="text-sm text-gray-600">{{ $daftar->count() }} produk di katalog</span>
                    </span>
                    <i class="fa-solid fa-chevron-right ml-auto text-xs text-gray-500" aria-hidden="true"></i>
                </button>
            @endforeach
            <div class="flex items-center gap-4 px-6 py-5 md:px-8">
                <i class="fa-regular fa-clock w-7 text-xl text-red-700" aria-hidden="true"></i>
                <div>
                    <h3 class="font-semibold">Jam Operasional</h3>
                    <p class="text-sm text-gray-600">{{ $jamOperasional }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
