@php
    $dasarFoto = 'images/aksesori/' . \Illuminate\Support\Str::slug($item->nama_laptop);
    $gambar = null;
    foreach (['jpg', 'png', 'webp'] as $format) {
        $foto = $dasarFoto . '.' . $format;
        if (is_file(public_path($foto))) {
            $gambar = asset($foto);
            break;
        }
    }
    $gambar ??= ($item->kategori ?? 'laptop') === 'laptop' ? $item->gambar_url : asset('images/aksesori/default.svg');
@endphp
<img src="{{ $gambar }}" alt="{{ $item->nama_laptop }}" loading="lazy" class="{{ $kelas }}">
