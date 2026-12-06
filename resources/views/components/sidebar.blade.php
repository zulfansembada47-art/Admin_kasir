<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-[#171717]/[0.08] bg-white transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] lg:static lg:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-14 items-center justify-between border-b border-[#171717]/[0.08] px-4">
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2.5 rounded-lg py-1 pr-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
            <img src="{{ asset('images/logo_kasir.png') }}"
                 alt="Logo KasirKu"
                 class="h-8 w-8 shrink-0 object-contain">
            <span class="text-[17px] font-semibold leading-none tracking-[-0.01em] text-[#171717]">
                Kasir<span class="text-[#b9382c]">Ku</span>
            </span>
        </a>

        <button id="sidebar-close-btn"
                type="button"
                aria-label="Tutup menu"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#737373] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 lg:hidden">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">

        <p class="mb-2 px-2.5 text-xs font-normal text-[#737373]">
            Menu utama
        </p>

        <div class="space-y-1">
            <a href="{{ route('dashboard') }}"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 {{ request()->routeIs('dashboard') ? 'bg-[#f4f4f5] font-medium text-[#171717] ring-1 ring-inset ring-[#171717]/[0.06]' : 'font-normal text-[#525252] hover:bg-[#f4f4f5]/70 hover:text-[#171717]' }}">
                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#b9382c]' : 'text-[#737373] group-hover:text-[#525252]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="7" height="9" x="3" y="3" rx="1" />
                    <rect width="7" height="5" x="14" y="3" rx="1" />
                    <rect width="7" height="9" x="14" y="12" rx="1" />
                    <rect width="7" height="5" x="3" y="16" rx="1" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kasir') }}"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 {{ request()->routeIs('kasir*') ? 'bg-[#f4f4f5] font-medium text-[#171717] ring-1 ring-inset ring-[#171717]/[0.06]' : 'font-normal text-[#525252] hover:bg-[#f4f4f5]/70 hover:text-[#171717]' }}">
                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('kasir*') ? 'text-[#b9382c]' : 'text-[#737373] group-hover:text-[#525252]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>
                <span>Kasir</span>
            </a>

            <a href="{{ route('barang-stok') }}"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 {{ request()->routeIs('barang-stok*') ? 'bg-[#f4f4f5] font-medium text-[#171717] ring-1 ring-inset ring-[#171717]/[0.06]' : 'font-normal text-[#525252] hover:bg-[#f4f4f5]/70 hover:text-[#171717]' }}">
                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('barang-stok*') ? 'text-[#b9382c]' : 'text-[#737373] group-hover:text-[#525252]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                    <path d="M12 22V12" />
                    <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                    <path d="m7.5 4.27 9 5.15" />
                </svg>
                <span>Barang Stok</span>
            </a>

            <a href="/kategori"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 font-normal text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5]/70 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                <svg class="h-4 w-4 shrink-0 text-[#737373] group-hover:text-[#525252]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                    <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                </svg>
                <span>Kategori</span>
            </a>
        </div>

        <p class="mt-6 mb-2 px-2.5 text-xs font-normal text-[#737373]">
            Laporan
        </p>

        <div class="space-y-1">
            <a href="/transaksi"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 font-normal text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5]/70 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                <svg class="h-4 w-4 shrink-0 text-[#737373] group-hover:text-[#525252]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                    <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                    <path d="M12 17.5v-11" />
                </svg>
                <span>Transaksi</span>
            </a>

            <a href="/laporan"
               class="group flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[14px] leading-5 font-normal text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5]/70 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                <svg class="h-4 w-4 shrink-0 text-[#737373] group-hover:text-[#525252]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                    <path d="M18 17V9" />
                    <path d="M13 17V5" />
                    <path d="M8 17v-3" />
                </svg>
                <span>Laporan penjualan</span>
            </a>
        </div>

    </nav>

    {{-- Footer sidebar --}}
    <div class="border-t border-[#171717]/[0.08] px-4 py-3">
        <div class="flex items-center justify-between text-xs text-[#737373]">
            <span>KasirKu</span>
            <span class="font-mono tabular-nums">v1.0</span>
        </div>
    </div>

</aside>
