@php
    $foto = 'images/aksesori/' . \Illuminate\Support\Str::slug($item->nama_laptop) . '.jpg';
    $gambar = is_file(public_path($foto))
        ? asset($foto)
        : (($item->kategori ?? 'laptop') === 'laptop' ? $item->gambar_url : asset('images/aksesori/default.svg'));
@endphp
<img src="{{ $gambar }}" alt="{{ $item->nama_laptop }}" loading="lazy" class="{{ $kelas }}">
