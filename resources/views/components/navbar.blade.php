@php
    $pengguna = auth()->user();
    $namaPengguna = $pengguna->name ?? 'Admin';
    $inisial = strtoupper(mb_substr($namaPengguna, 0, 1));
@endphp

<header class="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-[#171717]/[0.08] bg-white/95 px-5 backdrop-blur-xs sm:px-6 lg:px-8">

    {{-- Kiri: tombol menu mobile + status kasir --}}
    <div class="flex items-center gap-3">
        <button id="sidebar-open-btn"
                type="button"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="app-sidebar"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#171717]/[0.08] bg-[#f4f4f5] text-[#525252] transition-colors duration-150 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 lg:hidden">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>

        <div class="inline-flex items-center gap-2 text-[13px] text-[#525252]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#16a34a]" aria-hidden="true"></span>
            <span>Kasir aktif</span>
            <span class="hidden text-[#737373] sm:inline">·</span>
            <span class="hidden font-mono text-xs tabular-nums text-[#737373] sm:inline">Shift 1</span>
        </div>
    </div>

    {{-- Kanan: profil pengguna & keluar --}}
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2.5 pr-1">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#171717]/[0.08] bg-[#f4f4f5] text-xs font-medium text-[#171717]">
                {{ $inisial }}
            </div>
            <div class="hidden leading-tight sm:block">
                <p class="text-[13px] font-medium text-[#171717]">{{ $namaPengguna }}</p>
                <p class="text-xs text-[#737373]">Administrator</p>
            </div>
        </div>

        <span class="h-4 w-px bg-[#171717]/[0.08]" aria-hidden="true"></span>

        <a href="{{ route('logout') }}"
           class="inline-flex h-8 items-center gap-1.5 rounded-lg px-2.5 text-[13px] font-normal text-[#525252] transition-colors duration-150 hover:bg-[#f4f4f5] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 active:scale-[0.98]">
            <svg class="h-4 w-4 text-[#737373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" x2="9" y1="12" y2="12" />
            </svg>
            <span class="hidden sm:inline">Keluar</span>
        </a>
    </div>

</header>
