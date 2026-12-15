<div>
    <label for="gambar{{ $mode }}" class="form-label">Foto produk <span class="font-normal text-gray-500">(opsional)</span></label>
    <div class="flex items-center gap-3 rounded-md border border-dashed border-gray-300 p-3">
        <img id="pratinjau{{ $mode }}" alt="Pratinjau produk" hidden
             class="w-16 h-16 shrink-0 rounded border bg-white object-contain">
        <div class="min-w-0">
            <input type="file" id="gambar{{ $mode }}" name="gambar" accept="image/jpeg,image/png,image/webp"
                   aria-describedby="petunjuk{{ $mode }}"
                   class="block w-full text-xs text-gray-600 file:mr-2 file:rounded file:border-0 file:bg-red-50 file:px-3 file:py-2 file:font-semibold file:text-red-700 hover:file:bg-red-100">
            <p id="petunjuk{{ $mode }}" class="mt-1.5 text-xs text-gray-500">
                JPG, PNG, atau WebP hingga 2 MB.
                @if($mode === 'Edit') Kosongkan untuk mempertahankan foto saat ini. @endif
            </p>
        </div>
    </div>
</div>
