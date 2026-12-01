@extends('layouts.app')

@section('title', 'Transaksi Kasir')

@section('content')
<header class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Transaksi Kasir</h1>
    <p class="mt-1 text-sm text-gray-500">Catat penjualan laptop dan lihat riwayat pembayaran.</p>
</header>

<section class="panel mb-6" aria-labelledby="judulPenjualan">
    <h2 class="panel-title" id="judulPenjualan">
        <i class="fa-solid fa-cart-shopping mr-2" aria-hidden="true"></i>Penjualan Laptop
    </h2>
    <form action="{{ route('transaksi.store') }}" method="POST" id="formKasir"
          class="grid gap-5 p-4 sm:p-5 lg:grid-cols-3">
        @csrf
        <div class="min-w-0 space-y-4 lg:col-span-2">
            <div>
                <label for="selectLaptop" class="form-label">Laptop dari gudang</label>
                <select name="gudang_id" id="selectLaptop" class="form-input" required>
                    <option value="">{{ $laptops->isEmpty() ? 'Stok laptop kosong' : 'Pilih unit laptop' }}</option>
                    @foreach($laptops as $laptop)
                        <option value="{{ $laptop->id }}" data-harga="{{ $laptop->harga }}"
                                @selected(old('gudang_id') == $laptop->id)>
                            {{ $laptop->nama_laptop }} (Stok: {{ $laptop->stok }}) - Rp {{ number_format($laptop->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="inputJumlah" class="form-label">Jumlah unit</label>
                    <input type="number" name="jumlah" id="inputJumlah" value="{{ old('jumlah', 1) }}"
                           min="1" class="form-input" required>
                </div>
                <div>
                    <label for="inputBayar" class="form-label">Uang bayar (Rp)</label>
                    <input type="number" name="bayar" id="inputBayar" value="{{ old('bayar') }}"
                           min="0" class="form-input" required>
                </div>
            </div>
        </div>
        <div class="rounded border border-gray-200 bg-gray-50 p-4">
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm text-gray-600">Total tagihan</dt>
                    <dd id="labelTotal" class="text-2xl font-bold text-gray-900 tabular-nums">Rp 0</dd>
                </div>
                <div class="flex flex-wrap items-baseline justify-between gap-2 border-t border-gray-200 pt-3 text-sm">
                    <dt>Kembalian</dt>
                    <dd id="labelKembali" class="font-semibold tabular-nums">Rp 0</dd>
                </div>
            </dl>
            <button type="submit" class="btn-primary mt-4 w-full" @disabled($laptops->isEmpty())>
                <i class="fa-solid fa-receipt mr-2" aria-hidden="true"></i>Simpan Transaksi
            </button>
        </div>
    </form>
</section>

<section class="panel" aria-labelledby="judulRiwayat">
    <h2 class="panel-title" id="judulRiwayat">
        <i class="fa-solid fa-clock-rotate-left mr-2" aria-hidden="true"></i>Riwayat Transaksi
    </h2>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Kode transaksi</th>
                    <th scope="col">Nama laptop</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Total</th>
                    <th scope="col">Bayar</th>
                    <th scope="col">Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                    @foreach($trx->gudangs as $laptop)
                        <tr>
                            <td class="whitespace-nowrap text-gray-600">{{ $trx->kode_transaksi }}</td>
                            <td class="font-semibold">{{ $laptop->nama_laptop }}</td>
                            <td class="whitespace-nowrap">{{ $laptop->pivot->jumlah }} unit</td>
                            <td class="whitespace-nowrap font-semibold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap">Rp {{ number_format($trx->bayar, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap">Rp {{ number_format($trx->kembali, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="6" class="!py-10 text-center text-gray-500">Belum ada riwayat transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksis->hasPages())
        <div class="border-t border-gray-200 p-4">{{ $transaksis->links() }}</div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    const laptop = document.getElementById('selectLaptop');
    const jumlah = document.getElementById('inputJumlah');
    const bayar = document.getElementById('inputBayar');
    const totalLabel = document.getElementById('labelTotal');
    const kembaliLabel = document.getElementById('labelKembali');
    const rupiah = nilai => 'Rp ' + nilai.toLocaleString('id-ID');

    function perbaruiPembayaran() {
        const harga = Number(laptop.selectedOptions[0]?.dataset.harga || 0);
        const total = harga * Math.max(0, Number(jumlah.value));
        const kembali = Number(bayar.value) - total;
        totalLabel.textContent = rupiah(total);
        kembaliLabel.textContent = (kembali < 0 ? 'Kurang ' : '') + rupiah(Math.abs(kembali));
        kembaliLabel.classList.toggle('text-red-700', kembali < 0);
    }

    laptop.addEventListener('change', perbaruiPembayaran);
    jumlah.addEventListener('input', perbaruiPembayaran);
    bayar.addEventListener('input', perbaruiPembayaran);
    perbaruiPembayaran();
</script>
@endpush
