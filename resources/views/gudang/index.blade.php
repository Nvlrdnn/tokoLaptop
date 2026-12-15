@extends('layouts.app')

@section('title', 'Inventaris Gudang')

@section('content')

@php
    $items = $gudangs instanceof \Illuminate\Contracts\Pagination\Paginator
        ? collect($gudangs->items())
        : collect($gudangs);

    $totalJenis = $items->count();
    $totalStok = $items->sum('stok');

    $stokMenipis = $items->filter(function ($item) {
        return $item->stok > 0 && $item->stok <= 5;
    })->count();

    $cakupan = $gudangs instanceof \Illuminate\Contracts\Pagination\Paginator
        ? ' (halaman ini)'
        : '';
@endphp

<!-- Judul Halaman -->
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Inventaris Gudang
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola data produk, harga, dan ketersediaan stok.
        </p>
    </div>

    <button type="button"
            onclick="document.getElementById('modalTambah').showModal()"
            class="btn-primary">

        <i class="fa-solid fa-plus mr-2"></i>
        Tambah Produk

    </button>

</div>

<!-- Ringkasan Stok -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

    <div class="panel p-5">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">
                    Jenis Produk{{ $cakupan }}
                </p>

                <h2 class="text-2xl font-bold mt-1">
                    {{ $totalJenis }}
                </h2>
            </div>

            <i class="fa-solid fa-box-open text-3xl text-gray-400"></i>

        </div>

    </div>

    <div class="panel p-5">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">
                    Total Stok{{ $cakupan }}
                </p>

                <h2 class="text-2xl font-bold mt-1">
                    {{ $totalStok }} Unit
                </h2>
            </div>

            <i class="fa-solid fa-boxes-stacked text-3xl text-gray-400"></i>

        </div>

    </div>

    <div class="panel p-5">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">
                    Stok Menipis{{ $cakupan }}
                </p>

                <h2 class="text-2xl font-bold text-red-700 mt-1">
                    {{ $stokMenipis }} Item
                </h2>
            </div>

            <i class="fa-solid fa-circle-exclamation text-3xl text-red-600"></i>

        </div>

    </div>

</div>

<!-- Tabel Gudang -->
<section class="panel">

    <div class="panel-title">
        <i class="fa-solid fa-boxes-stacked mr-2"></i>
        Data Stok Produk
    </div>

    <!-- Pencarian dan Filter -->
    <div class="p-4 flex flex-wrap gap-3 border-b border-gray-200">

        <input type="search"
               id="searchGudang"
               placeholder="Cari nama produk atau spesifikasi..."
               aria-label="Cari produk"
               class="form-input flex-1 min-w-[180px]">

        <select id="filterStok"
                aria-label="Filter stok"
                class="form-input sm:!w-48">

            <option value="all">Semua Status</option>
            <option value="available">Stok Tersedia</option>
            <option value="low">Stok Menipis</option>
            <option value="empty">Stok Habis</option>

        </select>

    </div>

    <div class="overflow-x-auto">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Spesifikasi</th>
                    <th>Stok</th>
                    <th>Harga Unit</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="gudangTable">

                @foreach($gudangs as $item)

                    <tr class="gudang-row"
                        data-search="{{ $item->kategori ?? '' }} {{ $item->nama_laptop }} {{ $item->spesifikasi }}"
                        data-stock="{{ $item->stok }}">

                        <td class="text-gray-500">
                            #{{ $item->id }}
                        </td>

                        <td class="font-semibold">
                            <div class="flex items-center gap-3">
                                @include('katalog.foto-produk', ['kelas' => 'w-[72px] h-11 object-contain rounded bg-white'])
                                <div>
                                    {{ $item->nama_laptop }}
                                    @if(isset($item->kategori))
                                        <p class="text-xs font-normal text-gray-500">{{ ucfirst($item->kategori) }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td class="min-w-[200px]">
                            {{ $item->spesifikasi }}
                        </td>

                        <td class="whitespace-nowrap">

                            @if($item->stok > 5)

                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">
                                    {{ $item->stok }} Unit
                                </span>

                            @elseif($item->stok > 0)

                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">
                                    Sisa {{ $item->stok }} Unit
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">
                                    Habis
                                </span>

                            @endif

                        </td>

                        <td class="font-semibold whitespace-nowrap">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>

                            <div class="flex items-center gap-2">

                                <button type="button"
                                        data-url="{{ \Illuminate\Support\Facades\Route::has('gudang.update') ? route('gudang.update', $item->id) : url('/gudang/' . $item->id) }}"
                                        data-nama="{{ $item->nama_laptop }}"
                                        data-spesifikasi="{{ $item->spesifikasi }}"
                                        data-stok="{{ $item->stok }}"
                                        data-harga="{{ $item->harga }}"
                                        onclick="openEditModal(this)"
                                        class="border border-blue-300 text-blue-700 hover:bg-blue-50 rounded px-3 py-1.5 text-xs whitespace-nowrap">

                                    <i class="fa-solid fa-pen mr-1"></i>
                                    Edit

                                </button>

                                <form action="{{ route('gudang.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini dari gudang?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="border border-red-300 text-red-700 hover:bg-red-50 rounded px-3 py-1.5 text-xs whitespace-nowrap">

                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @endforeach

                <tr id="emptyGudang" hidden>
                    <td colspan="6" class="!text-center text-gray-500 !py-10">
                        Tidak ada data produk yang ditemukan.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    @if(method_exists($gudangs, 'links'))
        <div class="p-4 border-t border-gray-200">
            {{ $gudangs->links() }}

            <p class="text-xs text-gray-500 mt-2">
                Pencarian dan filter berlaku pada halaman yang sedang ditampilkan.
            </p>
        </div>
    @endif

</section>

<!-- Modal Tambah Produk -->
<dialog id="modalTambah" class="modal-box">

    <div class="panel-title flex justify-between items-center">

        <span>Tambah Produk Baru</span>

        <button type="button"
                onclick="document.getElementById('modalTambah').close()"
                aria-label="Tutup"
                class="text-gray-500 hover:text-red-700">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>

    <form action="{{ route('gudang.store') }}"
          method="POST" enctype="multipart/form-data"
          class="p-5 space-y-4">

        @csrf

        <div>
            <label for="namaTambah" class="form-label">
                Nama / Merek Produk
            </label>

            <input type="text"
                   name="nama_laptop"
                   id="namaTambah"
                   class="form-input"
                   placeholder="Contoh: ASUS Vivobook 14"
                   required>
        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label for="stokTambah" class="form-label">
                    Stok (Unit)
                </label>

                <input type="number"
                       id="stokTambah"
                       name="stok"
                       min="0"
                       step="1"
                       class="form-input"
                       required>
            </div>

            <div>
                <label for="hargaTambah" class="form-label">
                    Harga (Rp)
                </label>

                <input type="number"
                       id="hargaTambah"
                       name="harga"
                       min="0"
                       step="1"
                       class="form-input"
                       required>
            </div>

        </div>

        <div>
            <label for="spesifikasiTambah" class="form-label">
                Spesifikasi Lengkap
            </label>

            <textarea name="spesifikasi"
                      id="spesifikasiTambah"
                      rows="4"
                      class="form-input"
                      placeholder="Prosesor, RAM, penyimpanan, dan lainnya"
                      required></textarea>
        </div>

        @include('gudang.unggah-foto', ['mode' => 'Tambah'])

        <div class="flex justify-end gap-3 pt-3 border-t">

            <button type="button"
                    onclick="document.getElementById('modalTambah').close()"
                    class="btn-secondary">

                Batal

            </button>

            <button type="submit" class="btn-primary">
                Simpan Produk
            </button>

        </div>

    </form>

</dialog>

<!-- Modal Edit Produk -->
<dialog id="editModal" class="modal-box">

    <div class="panel-title flex justify-between items-center">

        <span>Edit Data Produk</span>

        <button type="button"
                onclick="document.getElementById('editModal').close()"
                aria-label="Tutup"
                class="text-gray-500 hover:text-red-700">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>

    <form id="editForm" enctype="multipart/form-data"
          method="POST"
          class="p-5 space-y-4">

        @csrf
        @method('PUT')

        <div>

            <label for="editNama" class="form-label">
                Nama Produk
            </label>

            <input type="text"
                   name="nama_laptop"
                   id="editNama"
                   class="form-input"
                   required>

        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>

                <label for="editStok" class="form-label">
                    Stok (Unit)
                </label>

                <input type="number"
                       name="stok"
                       id="editStok"
                       min="0"
                       step="1"
                       class="form-input"
                       required>

            </div>

            <div>

                <label for="editHarga" class="form-label">
                    Harga (Rp)
                </label>

                <input type="number"
                       name="harga"
                       id="editHarga"
                       min="0"
                       step="1"
                       class="form-input"
                       required>

            </div>

        </div>

        <div>
            <label for="editSpesifikasi" class="form-label">Spesifikasi</label>
            <textarea name="spesifikasi" id="editSpesifikasi" class="form-input" rows="3" required></textarea>
        </div>

        @include('gudang.unggah-foto', ['mode' => 'Edit'])

        <div class="flex justify-end gap-3 pt-3 border-t">

            <button type="button"
                    onclick="document.getElementById('editModal').close()"
                    class="btn-secondary">

                Batal

            </button>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</dialog>

@endsection

@push('scripts')

<script>
    function tampilkanFoto(input) {
        const preview = input.closest('form').querySelector('img');
        const file = input.files[0];
        if (preview.src.startsWith('blob:')) URL.revokeObjectURL(preview.src);
        input.setCustomValidity('');
        if (file && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            input.setCustomValidity('Pilih foto JPG, PNG, atau WebP.');
        } else if (file && file.size > 2 * 1024 * 1024) {
            input.setCustomValidity('Ukuran foto maksimal 2 MB.');
        }
        const src = file && input.validity.valid ? URL.createObjectURL(file) : input.dataset.awal;
        if (src) preview.src = src;
        else preview.removeAttribute('src');
        preview.hidden = !src;
        if (!input.validity.valid) input.reportValidity();
    }

    document.querySelectorAll('input[name="gambar"]').forEach(input => {
        input.addEventListener('change', () => tampilkanFoto(input));
    });

    function openEditModal(button) {

        const data = button.dataset;
        const foto = document.getElementById('gambarEdit');
        foto.value = '';
        foto.dataset.awal = button.closest('tr').querySelector('img').src;
        tampilkanFoto(foto);

        document.getElementById('editForm').action = data.url;
        document.getElementById('editSpesifikasi').value = data.spesifikasi;
        document.getElementById('editNama').value = data.nama;
        document.getElementById('editStok').value = data.stok;
        document.getElementById('editHarga').value = data.harga;

        document.getElementById('editModal').showModal();

    }

    function filterGudang() {

        const keyword = document.getElementById('searchGudang')
            .value.toLowerCase().trim();

        const status = document.getElementById('filterStok').value;

        const rows = document.querySelectorAll('.gudang-row');

        let jumlahTampil = 0;

        rows.forEach(row => {

            const stok = Number(row.dataset.stock);

            const cocokNama = row.dataset.search
                .toLowerCase()
                .includes(keyword);

            const cocokStok =
                status === 'all' ||
                (status === 'available' && stok > 0) ||
                (status === 'low' && stok > 0 && stok <= 5) ||
                (status === 'empty' && stok <= 0);

            row.hidden = !(cocokNama && cocokStok);

            if (!row.hidden) {
                jumlahTampil++;
            }

        });

        document.getElementById('emptyGudang').hidden =
            jumlahTampil !== 0;

    }

    document.getElementById('searchGudang')
        .addEventListener('input', filterGudang);

    document.getElementById('filterStok')
        .addEventListener('change', filterGudang);

    filterGudang();

</script>

@endpush
