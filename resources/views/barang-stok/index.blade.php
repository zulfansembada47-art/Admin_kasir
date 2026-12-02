@extends('layouts.app')

@section('title', 'Barang Stok · KasirKu')

@section('content')

<div class="kasir-enter">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-[28px] font-medium leading-[1.15] tracking-[-0.015em] text-[#171717] sm:text-[32px]">
                Barang stok
            </h1>
            <p class="mt-2 text-[14px] leading-5 text-[#525252]">
                Daftar barang, harga beli/jual, stok minimum, dan status ketersediaan
            </p>
        </div>

        <a href="{{ route('barang-stok.create') }}"
           class="inline-flex h-9 w-fit items-center gap-2 rounded-lg bg-[#b9382c] px-4 text-[13px] font-medium text-white shadow-[0_1px_2px_rgba(0,0,0,0.06)] transition-colors duration-150 hover:bg-[#9f2f24] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/50 active:scale-[0.98]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            <span>Tambah barang</span>
        </a>
    </div>

    @if (session('pesan-sukses'))
        <div role="status" class="mb-5 rounded-xl border border-[#16a34a]/25 bg-[#16a34a]/5 px-4 py-3 text-[13px] font-medium text-[#15803d]">
            {{ session('pesan-sukses') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-[#171717]/[0.08] bg-white shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
        @if ($produkList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#171717]">Belum ada barang</p>
                <p class="mt-1 text-[13px] text-[#737373]">Tambahkan barang pertama untuk mulai mencatat stok toko</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#171717]/[0.08] bg-[#fafafa] text-xs font-medium text-[#525252]">
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama barang</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3 text-right">Harga beli</th>
                            <th class="px-4 py-3 text-right">Harga jual</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-4 py-3 text-right">Min stok</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#171717]/[0.06] text-[13px]">
                        @foreach ($produkList as $barang)
                            @php
                                $stokRendah = $barang->stok <= $barang->min_stok;
                            @endphp
                            <tr class="transition-colors duration-150 hover:bg-[#fafafa]">
                                <td class="px-4 py-3 font-mono text-xs tabular-nums text-[#525252]">
                                    {{ $barang->kode_barang }}
                                </td>
                                <td class="px-4 py-3 font-medium text-[#171717]">
                                    {{ $barang->nama_barang }}
                                </td>
                                <td class="px-4 py-3 text-[#525252]">
                                    {{ $barang->kategori }}
                                </td>
                                <td class="px-4 py-3 text-[#525252]">
                                    {{ $barang->satuan }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums text-[#525252]">
                                    Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-medium tabular-nums text-[#171717]">
                                    Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums {{ $stokRendah ? 'font-medium text-[#dc2626]' : 'text-[#171717]' }}">
                                    {{ number_format($barang->stok, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums text-[#737373]">
                                    {{ number_format($barang->min_stok, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($barang->status === 'tersedia')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#16a34a]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#16a34a]" aria-hidden="true"></span>
                                            Tersedia
                                        </span>
                                    @elseif ($barang->status === 'habis')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#dc2626]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#dc2626]" aria-hidden="true"></span>
                                            Habis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#737373]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#737373]" aria-hidden="true"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('barang-stok.edit', $barang->id) }}"
                                           class="inline-flex h-7 items-center rounded-[6px] border border-[#171717]/[0.08] bg-white px-2.5 text-xs font-medium text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                                            Edit
                                        </a>
                                        <form action="{{ route('barang-stok.destroy', $barang->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus barang {{ addslashes($barang->nama_barang) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-7 items-center rounded-[6px] px-2.5 text-xs font-medium text-[#dc2626] transition-colors duration-150 hover:bg-[#dc2626]/10">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@endsection
