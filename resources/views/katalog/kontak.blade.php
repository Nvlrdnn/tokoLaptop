<section id="kontak" aria-labelledby="judulKontak" hidden>
    <div class="grid overflow-hidden rounded-md border border-gray-300 bg-white md:grid-cols-5">
        <div class="border-b border-gray-200 bg-gray-50 p-6 md:col-span-2 md:border-b-0 md:border-r md:p-10">
            <p class="text-sm font-semibold uppercase tracking-wide text-red-700">TechLaptop Store</p>
            <h2 id="judulKontak" class="mt-3 text-3xl font-bold text-gray-900">Kontak Admin</h2>
            <p class="mt-3 text-sm leading-6 text-gray-600">
                Tanyakan stok, minta rekomendasi produk, atau cek pesanan Anda lewat WhatsApp.
            </p>
            <dl class="mt-7 space-y-5 text-sm">
                <div>
                    <dt class="font-semibold"><i class="fa-brands fa-whatsapp mr-2 text-lg text-red-700" aria-hidden="true"></i>WhatsApp Admin</dt>
                    <dd class="mt-1 pl-6">
                        <a class="text-red-700 hover:underline" href="{{ $waAdmin }}" target="_blank" rel="noopener noreferrer">{{ $nomorAdmin }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="font-semibold"><i class="fa-regular fa-clock mr-2 text-red-700" aria-hidden="true"></i>Jam Operasional</dt>
                    <dd class="mt-1 pl-6 text-gray-600">{{ $jamOperasional }}</dd>
                </div>
            </dl>
        </div>
        <form id="formKontak" action="{{ $waAdmin }}" method="get" target="_blank" rel="noopener noreferrer"
              class="space-y-5 p-6 md:col-span-3 md:p-10">
            <h3 class="text-xl font-bold text-gray-900">Tulis pertanyaan</h3>
            <div>
                <label for="topik" class="mb-2 block text-sm font-semibold">Topik</label>
                <select id="topik" class="w-full rounded border border-gray-300 bg-white p-3 text-sm focus:border-red-600">
                    <option>Rekomendasi produk</option>
                    <option>Harga dan stok</option>
                    <option>Pesanan dan pengiriman</option>
                    <option>Garansi</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold" for="pesanAdmin">Pesan</label>
                <textarea id="pesanAdmin" required maxlength="700" rows="4" aria-describedby="infoPesan"
                          placeholder="Contoh: Laptop apa yang cocok untuk kuliah dengan anggaran Rp7 juta?"
                          class="block w-full resize-y rounded border border-gray-300 p-3 text-sm focus:border-red-600"></textarea>
                <input type="hidden" name="text" id="teksWhatsApp">
                <p id="infoPesan" class="mt-2 text-sm text-gray-500">Periksa dan kirim pesan Anda di WhatsApp.</p>
            </div>
            <button type="submit" class="inline-flex items-center gap-2 rounded bg-red-700 px-5 py-3 text-sm font-semibold text-white hover:bg-red-800">
                <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Buka WhatsApp
            </button>
        </form>
    </div>
</section>
