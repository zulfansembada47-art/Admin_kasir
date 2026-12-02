@extends('layouts.app')

@section('title', 'Edit Barang · KasirKu')

@section('content')

<div class="kasir-enter mx-auto max-w-3xl">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-[28px] font-medium leading-[1.15] tracking-[-0.015em] text-[#171717]">
                Edit barang
            </h1>
            <p class="mt-2 text-[14px] leading-5 text-[#525252]">
                Perbarui informasi dan jumlah stok untuk {{ $barang->nama_barang }}
            </p>
        </div>

        <a href="{{ route('barang-stok') }}"
           class="inline-flex h-9 items-center rounded-lg border border-[#171717]/[0.1] bg-white px-3.5 text-[13px] font-medium text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
            Kembali
        </a>
    </div>

    <form action="{{ route('barang-stok.update', $barang->id) }}" method="POST"
          class="rounded-xl border border-[#171717]/[0.08] bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
        @csrf
        @method('PUT')

        @include('barang-stok._form', ['barang' => $barang])

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-[#171717]/[0.08] pt-5">
            <a href="{{ route('barang-stok') }}"
               class="inline-flex h-9 items-center rounded-lg border border-[#171717]/[0.1] bg-white px-4 text-[13px] font-medium text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex h-9 items-center rounded-lg bg-[#b9382c] px-4 text-[13px] font-medium text-white shadow-[0_1px_2px_rgba(0,0,0,0.06)] transition-colors duration-150 hover:bg-[#9f2f24] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/50 active:scale-[0.98]">
                Simpan perubahan
            </button>
        </div>
    </form>

</div>

@endsection
