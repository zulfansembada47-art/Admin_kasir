@extends('layouts.app')

@section('title', 'Kasir · KasirKu')

@section('content')

@php
    $daftarKategori = $barangList->pluck('kategori')->filter()->unique()->values();
@endphp

<div class="kasir-enter">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-[28px] font-medium leading-[1.15] tracking-[-0.015em] text-[#171717] sm:text-[32px]">
                Kasir
            </h1>
            <p class="mt-2 text-[14px] leading-5 text-[#525252]">
                Pilih menu, atur jumlah pesanan, dan proses pembayaran tunai
            </p>
        </div>

        <a href="{{ route('barang-stok') }}"
           class="inline-flex h-9 w-fit items-center gap-2 rounded-lg border border-[#171717]/[0.1] bg-white px-4 text-[13px] font-medium text-[#171717] shadow-[0_1px_2px_rgba(0,0,0,0.04)] transition-colors duration-150 hover:bg-[#f4f4f5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
            <svg class="h-4 w-4 text-[#525252]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                <path d="M12 22V12" />
            </svg>
            <span>Cek barang stok</span>
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('pesan-sukses'))
        <div role="status" class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-[#16a34a]/25 bg-[#16a34a]/5 px-4 py-3 text-[13px] font-medium text-[#15803d]">
            <span>{{ session('pesan-sukses') }}</span>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-[#dc2626]/25 bg-[#dc2626]/5 px-4 py-3 text-[13px] text-[#dc2626]">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">

        {{-- Kiri: Katalog & Filter --}}
        <section aria-label="Daftar menu kasir" class="xl:col-span-7">
            <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">

                {{-- Pencarian & Filter Kategori --}}
                <div class="flex flex-col gap-3 border-b border-[#171717]/[0.06] pb-4">
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#737373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input type="search"
                               id="cari-barang"
                               placeholder="Cari nama atau kode barang"
                               autocomplete="off"
                               class="h-10 w-full rounded-lg border border-[#171717]/[0.1] bg-[#fafafa] pr-3.5 pl-10 text-[13px] text-[#171717] outline-none transition-colors duration-150 placeholder:text-[#737373] focus:border-[#b9382c] focus:bg-white focus:ring-2 focus:ring-[#b9382c]/15">
                    </div>

                    @if ($daftarKategori->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter kategori">
                            <button type="button"
                                    data-kategori="semua"
                                    aria-selected="true"
                                    class="kategori-tab h-7 rounded-[6px] bg-[#171717] px-3 text-xs font-medium text-white transition-colors duration-150">
                                Semua
                            </button>
                            @foreach ($daftarKategori as $kat)
                                <button type="button"
                                        data-kategori="{{ strtolower($kat) }}"
                                        aria-selected="false"
                                        class="kategori-tab h-7 rounded-[6px] border border-[#171717]/[0.08] bg-white px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                                    {{ $kat }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Grid Produk --}}
                @if ($barangList->isEmpty())
                    <div class="py-12 text-center">
                        <p class="text-[14px] font-medium text-[#171717]">Belum ada barang tersedia</p>
                        <p class="mt-1 text-[13px] text-[#737373]">Tambahkan stok barang terlebih dahulu di menu Barang stok</p>
                    </div>
                @else
                    <div id="katalog-grid" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($barangList as $barang)
                            <button type="button"
                                    data-id="{{ $barang->id }}"
                                    data-nama="{{ strtolower($barang->nama_barang) }}"
                                    data-kode="{{ strtolower($barang->kode_barang) }}"
                                    data-kategori="{{ strtolower($barang->kategori) }}"
                                    onclick="tambahItem({{ $barang->id }}, @js($barang->nama_barang), @js($barang->kode_barang), {{ $barang->harga_jual }}, {{ $barang->stok }}, @js($barang->satuan))"
                                    class="barang-card group flex flex-col justify-between rounded-xl border border-[#171717]/[0.08] bg-white p-4 text-left transition-colors duration-150 hover:border-[#b9382c]/40 hover:bg-[#fafafa] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 active:scale-[0.99]">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-[14px] font-medium text-[#171717] group-hover:text-[#b9382c]">
                                            {{ $barang->nama_barang }}
                                        </p>
                                        <p class="mt-1 font-mono text-xs tabular-nums text-[#737373]">
                                            {{ $barang->kode_barang }} · {{ $barang->kategori }}
                                        </p>
                                    </div>
                                    <span id="badge-qty-{{ $barang->id }}"
                                          class="hidden shrink-0 rounded-[6px] bg-[#b9382c] px-2 py-0.5 font-mono text-xs font-medium tabular-nums text-white">
                                        0
                                    </span>
                                </div>

                                <div class="mt-4 flex items-baseline justify-between border-t border-[#171717]/[0.06] pt-3">
                                    <span class="font-mono text-[14px] font-medium tabular-nums text-[#171717]">
                                        Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                    </span>
                                    <span class="font-mono text-xs tabular-nums text-[#737373]">
                                        Stok {{ $barang->stok }} {{ $barang->satuan }}
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <p id="katalog-kosong" class="hidden py-10 text-center text-[13px] text-[#737373]">
                        Tidak ada barang yang cocok dengan pencarian
                    </p>
                @endif

            </div>
        </section>

        {{-- Kanan: Keranjang & Pembayaran --}}
        <section aria-label="Keranjang transaksi" class="xl:col-span-5">
            <div class="sticky top-20 rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">

                <div class="flex items-center justify-between border-b border-[#171717]/[0.06] pb-4">
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-base font-medium text-[#171717]">Keranjang</h2>
                        <span id="keranjang-count" class="font-mono text-xs tabular-nums text-[#737373]">0 item</span>
                    </div>

                    <button type="button"
                            id="btn-kosongkan"
                            onclick="kosongkanKeranjang()"
                            class="hidden text-xs font-medium text-[#737373] transition-colors duration-150 hover:text-[#dc2626]">
                        Kosongkan
                    </button>
                </div>

                <form action="{{ route('kasir.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf

                    <div id="keranjang-kosong"
                         class="rounded-lg border border-dashed border-[#171717]/[0.12] px-4 py-10 text-center text-[13px] text-[#737373]">
                        Klik barang di sebelah kiri untuk menambahkan ke pesanan
                    </div>

                    <div id="keranjang-list" class="hidden max-h-[300px] divide-y divide-[#171717]/[0.06] overflow-y-auto pr-1"></div>

                    {{-- Ringkasan & Nominal Bayar --}}
                    <div class="space-y-3 border-t border-[#171717]/[0.08] pt-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-[13px] text-[#525252]">Total belanja</span>
                            <span id="kasir-total" class="font-mono text-[24px] font-medium leading-none tabular-nums text-[#171717]">
                                Rp 0
                            </span>
                        </div>

                        <div class="space-y-2 pt-1">
                            <div class="flex items-center justify-between">
                                <label for="bayar" class="text-[13px] font-medium text-[#171717]">Nominal bayar (Rp)</label>
                                <button type="button"
                                        onclick="isiUangPas()"
                                        class="text-xs font-medium text-[#b9382c] transition-colors duration-150 hover:text-[#9f2f24]">
                                    Uang pas
                                </button>
                            </div>

                            <input type="number"
                                   id="bayar"
                                   name="bayar"
                                   min="0"
                                   value="{{ old('bayar', 0) }}"
                                   class="h-10 w-full rounded-lg border border-[#171717]/[0.12] bg-white px-3.5 font-mono text-[14px] tabular-nums text-[#171717] outline-none transition-colors duration-150 focus:border-[#b9382c] focus:ring-2 focus:ring-[#b9382c]/15">

                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" onclick="tambahNominal(20000)"
                                        class="h-8 rounded-lg border border-[#171717]/[0.08] bg-[#fafafa] font-mono text-xs tabular-nums text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                                    +20 rb
                                </button>
                                <button type="button" onclick="tambahNominal(50000)"
                                        class="h-8 rounded-lg border border-[#171717]/[0.08] bg-[#fafafa] font-mono text-xs tabular-nums text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                                    +50 rb
                                </button>
                                <button type="button" onclick="tambahNominal(100000)"
                                        class="h-8 rounded-lg border border-[#171717]/[0.08] bg-[#fafafa] font-mono text-xs tabular-nums text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]">
                                    +100 rb
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-[#171717]/[0.06] pt-3 text-[13px]">
                            <span id="kembalian-label" class="text-[#525252]">Kembalian</span>
                            <span id="kasir-kembalian" class="font-mono font-medium tabular-nums text-[#171717]">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit"
                            id="btn-bayar"
                            disabled
                            class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-[#b9382c] px-4 text-[13px] font-medium text-white shadow-[0_1px_2px_rgba(0,0,0,0.06)] transition-colors duration-150 hover:bg-[#9f2f24] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/50 active:scale-[0.98] disabled:cursor-not-allowed disabled:bg-[#e5e5e5] disabled:text-[#a3a3a3] disabled:shadow-none">
                        Proses pembayaran
                    </button>
                </form>

            </div>
        </section>

    </div>

</div>

<script>
    const keranjang = new Map();
    const listEl = document.getElementById('keranjang-list');
    const kosongEl = document.getElementById('keranjang-kosong');
    const countEl = document.getElementById('keranjang-count');
    const btnKosongkan = document.getElementById('btn-kosongkan');
    const totalEl = document.getElementById('kasir-total');
    const bayarEl = document.getElementById('bayar');
    const kembalianLabelEl = document.getElementById('kembalian-label');
    const kembalianEl = document.getElementById('kasir-kembalian');
    const btnBayar = document.getElementById('btn-bayar');

    const formatRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function getTotal() {
        let total = 0;
        keranjang.forEach((item) => { total += item.harga * item.qty; });
        return total;
    }

    function tambahItem(id, nama, kode, harga, maks, satuan) {
        const ada = keranjang.get(id);
        const qtyBaru = ada ? Math.min(ada.qty + 1, maks) : 1;
        keranjang.set(id, { id, nama, kode, harga, qty: qtyBaru, maks, satuan });
        renderKeranjang();
    }

    function ubahQty(id, delta) {
        const item = keranjang.get(id);
        if (!item) return;
        const qtyBaru = item.qty + delta;
        if (qtyBaru <= 0) {
            keranjang.delete(id);
        } else {
            item.qty = Math.min(qtyBaru, item.maks);
        }
        renderKeranjang();
    }

    function hapusItem(id) {
        keranjang.delete(id);
        renderKeranjang();
    }

    function kosongkanKeranjang() {
        keranjang.clear();
        bayarEl.value = 0;
        renderKeranjang();
    }

    function isiUangPas() {
        bayarEl.value = getTotal();
        updatePembayaran();
    }

    function tambahNominal(nominal) {
        bayarEl.value = Number(bayarEl.value || 0) + nominal;
        updatePembayaran();
    }

    function updatePembayaran() {
        const total = getTotal();
        const bayar = Number(bayarEl.value || 0);
        const selisih = bayar - total;
        const adaItem = keranjang.size > 0;

        if (!adaItem) {
            kembalianLabelEl.textContent = 'Kembalian';
            kembalianEl.textContent = formatRp(0);
            kembalianEl.className = 'font-mono font-medium tabular-nums text-[#171717]';
            btnBayar.disabled = true;
            return;
        }

        if (selisih < 0) {
            kembalianLabelEl.textContent = 'Kurang bayar';
            kembalianEl.textContent = formatRp(Math.abs(selisih));
            kembalianEl.className = 'font-mono font-medium tabular-nums text-[#dc2626]';
            btnBayar.disabled = true;
        } else {
            kembalianLabelEl.textContent = 'Kembalian';
            kembalianEl.textContent = formatRp(selisih);
            kembalianEl.className = 'font-mono font-medium tabular-nums text-[#16a34a]';
            btnBayar.disabled = false;
        }
    }

    function syncBadges() {
        document.querySelectorAll('[id^="badge-qty-"]').forEach((el) => {
            const id = Number(el.id.replace('badge-qty-', ''));
            const item = keranjang.get(id);
            if (item && item.qty > 0) {
                el.textContent = item.qty + '×';
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });
    }

    function renderKeranjang() {
        const entries = Array.from(keranjang.values());
        let total = 0;
        let totalQty = 0;

        syncBadges();

        if (entries.length === 0) {
            kosongEl.classList.remove('hidden');
            listEl.classList.add('hidden');
            btnKosongkan.classList.add('hidden');
            listEl.innerHTML = '';
            countEl.textContent = '0 item';
            totalEl.textContent = formatRp(0);
            updatePembayaran();
            return;
        }

        kosongEl.classList.add('hidden');
        listEl.classList.remove('hidden');
        btnKosongkan.classList.remove('hidden');

        listEl.innerHTML = entries.map((item, idx) => {
            const subtotal = item.harga * item.qty;
            total += subtotal;
            totalQty += item.qty;
            return `
                <div class="flex items-center justify-between gap-3 py-3 text-[13px]">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-[#171717]">${item.nama}</p>
                        <p class="mt-0.5 font-mono text-xs tabular-nums text-[#737373]">
                            ${formatRp(item.harga)} · Subtotal ${formatRp(subtotal)}
                        </p>
                        <input type="hidden" name="items[${idx}][id]" value="${item.id}">
                        <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button" onclick="ubahQty(${item.id}, -1)" aria-label="Kurangi jumlah"
                                class="flex h-7 w-7 items-center justify-center rounded-[6px] border border-[#171717]/[0.1] text-xs font-medium text-[#525252] transition-colors hover:bg-[#f4f4f5] hover:text-[#171717]">-</button>
                        <span class="w-6 text-center font-mono text-xs font-medium tabular-nums text-[#171717]">${item.qty}</span>
                        <button type="button" onclick="ubahQty(${item.id}, 1)" aria-label="Tambah jumlah"
                                class="flex h-7 w-7 items-center justify-center rounded-[6px] border border-[#171717]/[0.1] text-xs font-medium text-[#525252] transition-colors hover:bg-[#f4f4f5] hover:text-[#171717]">+</button>
                        <button type="button" onclick="hapusItem(${item.id})" aria-label="Hapus item"
                                class="ml-1 flex h-7 w-7 items-center justify-center rounded-[6px] text-xs text-[#737373] transition-colors hover:bg-[#dc2626]/10 hover:text-[#dc2626]">×</button>
                    </div>
                </div>
            `;
        }).join('');

        countEl.textContent = totalQty + ' item';
        totalEl.textContent = formatRp(total);
        updatePembayaran();
    }

    bayarEl.addEventListener('input', updatePembayaran);

    // Filter pencarian & kategori
    const cariEl = document.getElementById('cari-barang');
    const kategoriTabs = document.querySelectorAll('.kategori-tab');
    const cards = document.querySelectorAll('.barang-card');
    const katalogKosong = document.getElementById('katalog-kosong');
    let kategoriAktif = 'semua';

    function filterKatalog() {
        const q = (cariEl ? cariEl.value : '').trim().toLowerCase();
        let tampil = 0;

        cards.forEach((card) => {
            const cocokKategori = kategoriAktif === 'semua' || card.dataset.kategori === kategoriAktif;
            const cocokCari = !q || card.dataset.nama.includes(q) || card.dataset.kode.includes(q);
            const show = cocokKategori && cocokCari;
            card.classList.toggle('hidden', !show);
            if (show) tampil++;
        });

        if (katalogKosong) {
            katalogKosong.classList.toggle('hidden', tampil > 0);
        }
    }

    if (cariEl) {
        cariEl.addEventListener('input', filterKatalog);
    }

    kategoriTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            kategoriAktif = tab.dataset.kategori;
            kategoriTabs.forEach((btn) => {
                const aktif = btn === tab;
                btn.setAttribute('aria-selected', aktif ? 'true' : 'false');
                btn.className = aktif
                    ? 'kategori-tab h-7 rounded-[6px] bg-[#171717] px-3 text-xs font-medium text-white transition-colors duration-150'
                    : 'kategori-tab h-7 rounded-[6px] border border-[#171717]/[0.08] bg-white px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717]';
            });
            filterKatalog();
        });
    });
</script>

@endsection
