
<aside class="w-64 min-h-screen bg-white border-r border-slate-200 flex flex-col">

    {{-- Logo --}}
    <div class="h-16 flex items-center px-6 border-b border-slate-100">
        <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
            K
        </div>

        <h1 class="ml-3 text-xl font-bold text-slate-800">
            KasirKu
        </h1>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 px-4 py-6">

        <p class="text-xs font-semibold text-slate-400 uppercase mb-4">
            Menu Utama
        </p>

        <div class="space-y-2">

           <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>▦</span>
                Dashboard
            </a>

            <a href="/kasir"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50">
                <span>🛒</span>
                Kasir
            </a>

            <a href="{{ route('produk') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ request()->routeIs('produk*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>📦</span>
                Produk
            </a>

            <a href="/kategori"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50">
                <span>▤</span>
                Kategori
            </a>

        </div>

        <p class="text-xs font-semibold text-slate-400 uppercase mt-8 mb-4">
            Laporan
        </p>

        <div class="space-y-2">

            <a href="/transaksi"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50">
                <span>▣</span>
                Transaksi
            </a>

            <a href="/laporan"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50">
                <span>▥</span>
                Laporan Penjualan
            </a>

        </div>

    </nav>

    {{-- Footer sidebar --}}
    <div class="p-4 border-t border-slate-100">
        <p class="text-xs text-slate-400">
            KasirKu v1.0
        </p>
    </div>

</aside>
