@php
    $item = $barang ?? null;
@endphp

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

    <div class="space-y-1.5">
        <label for="kode_barang" class="block text-[13px] font-medium text-[#171717]">Kode barang</label>
        <input type="text" id="kode_barang" name="kode_barang"
               value="{{ old('kode_barang', $item->kode_barang ?? '') }}"
               placeholder="BRG-001"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[13px] text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('kode_barang')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="nama_barang" class="block text-[13px] font-medium text-[#171717]">Nama barang</label>
        <input type="text" id="nama_barang" name="nama_barang"
               value="{{ old('nama_barang', $item->nama_barang ?? '') }}"
               placeholder="Contoh: Kopi Arabika 250g"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 text-[14px] text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('nama_barang')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="kategori" class="block text-[13px] font-medium text-[#171717]">Kategori</label>
        <input type="text" id="kategori" name="kategori"
               value="{{ old('kategori', $item->kategori ?? '') }}"
               placeholder="Contoh: Minuman"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 text-[14px] text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('kategori')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="satuan" class="block text-[13px] font-medium text-[#171717]">Satuan</label>
        <input type="text" id="satuan" name="satuan"
               value="{{ old('satuan', $item->satuan ?? '') }}"
               placeholder="Contoh: pcs, dus, kg"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 text-[14px] text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('satuan')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="harga_beli" class="block text-[13px] font-medium text-[#171717]">Harga beli (Rp)</label>
        <input type="number" id="harga_beli" name="harga_beli" min="0"
               value="{{ old('harga_beli', $item->harga_beli ?? '') }}"
               placeholder="0"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[14px] tabular-nums text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('harga_beli')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="harga_jual" class="block text-[13px] font-medium text-[#171717]">Harga jual (Rp)</label>
        <input type="number" id="harga_jual" name="harga_jual" min="0"
               value="{{ old('harga_jual', $item->harga_jual ?? '') }}"
               placeholder="0"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[14px] tabular-nums text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#a3a3a3] focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('harga_jual')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="stok" class="block text-[13px] font-medium text-[#171717]">Stok saat ini</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $item->stok ?? 0) }}"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[14px] tabular-nums text-[#171717] outline-none transition-colors duration-150 focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('stok')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="min_stok" class="block text-[13px] font-medium text-[#171717]">Stok minimum</label>
        <input type="number" id="min_stok" name="min_stok" min="0"
               value="{{ old('min_stok', $item->min_stok ?? 5) }}"
               class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[14px] tabular-nums text-[#171717] outline-none transition-colors duration-150 focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
        @error('min_stok')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5 sm:col-span-2">
        <label for="status" class="block text-[13px] font-medium text-[#171717]">Status</label>
        @php
            $statusSekarang = old('status', $item->status ?? 'tersedia');
        @endphp
        <select id="status" name="status"
                class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 text-[14px] text-[#171717] outline-none transition-colors duration-150 focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">
            <option value="tersedia" {{ $statusSekarang === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="habis" {{ $statusSekarang === 'habis' ? 'selected' : '' }}>Habis</option>
            <option value="nonaktif" {{ $statusSekarang === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')
            <p class="text-xs text-[#dc2626]">{{ $message }}</p>
        @enderror
    </div>

</div>
