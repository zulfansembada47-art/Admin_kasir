@extends('layouts.app')

@section('title', 'Dashboard · KasirKu')

@section('content')

@php
    $labelHarian  = $labelHarian  ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $dataHarian   = $dataHarian   ?? [1200000, 1800000, 1500000, 2100000, 1900000, 3000000, 2500000];

    $labelBulanan = $labelBulanan ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dataBulanan  = $dataBulanan  ?? [32000000, 28000000, 35000000, 41000000, 38000000, 45000000, 43000000, 47000000, 44000000, 50000000, 53000000, 60000000];

    $labelTahunan = $labelTahunan ?? ['2022', '2023', '2024', '2025', '2026'];
    $dataTahunan  = $dataTahunan  ?? [250000000, 310000000, 390000000, 450000000, 516000000];

    $totalHariIni   = $totalHariIni   ?? (int) end($dataHarian);
    $totalBulanIni  = $totalBulanIni  ?? (int) end($dataBulanan);
    $totalTahunIni  = $totalTahunIni  ?? (int) end($dataTahunan);
    $totalPenjualan = $totalPenjualan ?? 48;
    $jumlahProduk   = $jumlahProduk   ?? 120;
    $totalPelanggan = $totalPelanggan ?? 85;

    $rataRataTransaksi = $totalPenjualan > 0 ? (int) round($totalHariIni / $totalPenjualan) : 0;
    $totalKumulatif = array_sum($dataTahunan);
    $maksTahunan = max($dataTahunan) ?: 1;

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $periodeLabel = $namaBulan[(int) now()->format('n')] . ' ' . now()->format('Y');

    $formatRp = fn (int|float $nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
@endphp

<div class="kasir-enter">

    {{-- Header halaman --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-[28px] font-medium leading-[1.15] tracking-[-0.015em] text-[#171717] sm:text-[32px]">
                Dashboard
            </h1>
            <p class="mt-2 text-[14px] leading-5 text-[#525252]">
                {{ $periodeLabel }} · Ringkasan penjualan dan inventaris toko
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('barang-stok.create') }}"
               class="inline-flex h-9 items-center gap-2 rounded-lg border border-[#171717]/[0.1] bg-white px-4 text-[13px] font-medium text-[#171717] shadow-[0_1px_2px_rgba(0,0,0,0.04)] transition-colors duration-150 hover:bg-[#f4f4f5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 active:scale-[0.98]">
                <svg class="h-4 w-4 text-[#525252]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Tambah produk</span>
            </a>

            <a href="/kasir"
               class="inline-flex h-9 items-center gap-2 rounded-lg bg-[#b9382c] px-4 text-[13px] font-medium text-white shadow-[0_1px_2px_rgba(0,0,0,0.06)] transition-colors duration-150 hover:bg-[#9f2f24] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/50 active:scale-[0.98]">
                <span>Buka kasir</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>

    {{-- Baris metrik utama (4 kartu seimbang) --}}
    <section aria-label="Ringkasan penjualan" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
            <p class="text-[13px] leading-5 text-[#525252]">Penjualan hari ini</p>
            <p class="mt-2 text-[28px] font-medium leading-none tracking-[-0.01em] tabular-nums text-[#171717]">
                {{ $formatRp($totalHariIni) }}
            </p>
            <p class="mt-3 text-xs tabular-nums text-[#16a34a]">
                +12,4% <span class="text-[#737373]">vs kemarin</span>
            </p>
        </div>

        <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
            <p class="text-[13px] leading-5 text-[#525252]">Penjualan bulan ini</p>
            <p class="mt-2 text-[28px] font-medium leading-none tracking-[-0.01em] tabular-nums text-[#171717]">
                {{ $formatRp($totalBulanIni) }}
            </p>
            <p class="mt-3 text-xs tabular-nums text-[#16a34a]">
                +13,2% <span class="text-[#737373]">vs bulan lalu</span>
            </p>
        </div>

        <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
            <p class="text-[13px] leading-5 text-[#525252]">Penjualan tahun ini</p>
            <p class="mt-2 text-[28px] font-medium leading-none tracking-[-0.01em] tabular-nums text-[#171717]">
                {{ $formatRp($totalTahunIni) }}
            </p>
            <p class="mt-3 text-xs tabular-nums text-[#16a34a]">
                +14,7% <span class="text-[#737373]">vs 2025</span>
            </p>
        </div>

        <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
            <p class="text-[13px] leading-5 text-[#525252]">Total seluruh penjualan</p>
            <p class="mt-2 text-[28px] font-medium leading-none tracking-[-0.01em] tabular-nums text-[#171717]">
                {{ number_format($totalPenjualan, 0, ',', '.') }}
            </p>
            <p class="mt-3 text-xs tabular-nums text-[#737373]">
                Rata-rata {{ $formatRp($rataRataTransaksi) }} per transaksi
            </p>
        </div>

    </section>

    {{-- Bagian utama: 1 grafik dominan + 1 panel ringkasan toko & rincian tahunan --}}
    <section aria-label="Analitik penjualan" class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-12">

        {{-- Grafik utama --}}
        <div class="rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)] sm:p-6 xl:col-span-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="chart-title" class="text-base font-medium leading-6 text-[#171717]">
                        Tren penjualan harian
                    </h2>
                    <p id="chart-subtitle" class="mt-1 text-[13px] leading-5 text-[#737373]">
                        7 hari terakhir dalam rupiah
                    </p>
                </div>

                {{-- Pemilih periode (nested radius: 10px - 4px = 6px) --}}
                <div role="tablist"
                     aria-label="Periode grafik penjualan"
                     class="inline-flex w-fit items-center gap-1 rounded-[10px] border border-[#171717]/[0.06] bg-[#f4f4f5] p-1">
                    <button type="button" role="tab" aria-selected="true" data-periode="harian"
                            class="periode-tab h-7 rounded-[6px] bg-white px-3 text-xs font-medium text-[#171717] shadow-[0_1px_2px_rgba(0,0,0,0.06)] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                        Harian
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-periode="bulanan"
                            class="periode-tab h-7 rounded-[6px] px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                        Bulanan
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-periode="tahunan"
                            class="periode-tab h-7 rounded-[6px] px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                        Tahunan
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-periode="total"
                            class="periode-tab h-7 rounded-[6px] px-3 text-xs font-medium text-[#525252] transition-colors duration-150 hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40">
                        Kumulatif
                    </button>
                </div>
            </div>

            {{-- Ringkasan angka grafik aktif --}}
            <div class="mt-5 flex flex-wrap items-baseline justify-between gap-2 border-b border-[#171717]/[0.06] pb-4">
                <div class="flex items-baseline gap-2.5">
                    <span id="chart-total" class="text-xl font-medium tabular-nums text-[#171717]">
                        {{ $formatRp(array_sum($dataHarian)) }}
                    </span>
                    <span id="chart-total-label" class="text-xs text-[#737373]">
                        Total 7 hari
                    </span>
                </div>
                <p id="chart-peak" class="font-mono text-xs tabular-nums text-[#737373]">
                    Puncak: {{ $formatRp(max($dataHarian)) }}
                </p>
            </div>

            <div class="relative mt-5 h-[300px]">
                <canvas id="grafikUtama"></canvas>
            </div>
        </div>

        {{-- Panel samping: inventaris & rincian tahunan --}}
        <div class="flex flex-col justify-between rounded-xl border border-[#171717]/[0.08] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)] sm:p-6 xl:col-span-4">

            <div>
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-medium leading-6 text-[#171717]">Ringkasan toko</h2>
                    <a href="{{ route('barang-stok') }}"
                       class="text-xs font-medium text-[#b9382c] transition-colors duration-150 hover:text-[#9f2f24] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#b9382c]/40 rounded">
                        Kelola produk
                    </a>
                </div>

                <dl class="mt-4 divide-y divide-[#171717]/[0.06]">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[13px] text-[#525252]">Jumlah produk</dt>
                        <dd class="font-mono text-[13px] font-medium tabular-nums text-[#171717]">
                            {{ number_format($jumlahProduk, 0, ',', '.') }} item
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[13px] text-[#525252]">Total pelanggan</dt>
                        <dd class="font-mono text-[13px] font-medium tabular-nums text-[#171717]">
                            {{ number_format($totalPelanggan, 0, ',', '.') }} orang
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[13px] text-[#525252]">Rata-rata struk</dt>
                        <dd class="font-mono text-[13px] font-medium tabular-nums text-[#171717]">
                            {{ $formatRp($rataRataTransaksi) }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 border-t border-[#171717]/[0.08] pt-5">
                <div class="flex items-baseline justify-between">
                    <h3 class="text-[14px] font-medium text-[#171717]">Performa tahunan</h3>
                    <span class="font-mono text-xs tabular-nums text-[#737373]">
                        {{ $labelTahunan[0] ?? '2022' }}–{{ end($labelTahunan) ?: '2026' }}
                    </span>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($labelTahunan as $i => $tahun)
                        @php
                            $nilai = (int) ($dataTahunan[$i] ?? 0);
                            $persen = (int) round(($nilai / $maksTahunan) * 100);
                            $terbaru = $loop->last;
                        @endphp
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs tabular-nums">
                                <span class="font-mono {{ $terbaru ? 'font-medium text-[#171717]' : 'text-[#525252]' }}">
                                    {{ $tahun }}
                                </span>
                                <span class="font-mono {{ $terbaru ? 'font-medium text-[#171717]' : 'text-[#525252]' }}">
                                    {{ $formatRp($nilai) }}
                                </span>
                            </div>
                            <div class="h-1 w-full overflow-hidden rounded-full bg-[#f4f4f5]">
                                <div class="h-full rounded-full {{ $terbaru ? 'bg-[#b9382c]' : 'bg-[#d4d4d8]' }}"
                                     style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#171717]/[0.06] pt-3 text-xs tabular-nums">
                    <span class="text-[#525252]">Total kumulatif</span>
                    <span class="font-mono font-medium text-[#171717]">{{ $formatRp($totalKumulatif) }}</span>
                </div>
            </div>

        </div>

    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    (function () {
        const formatRupiah = (nilai) => 'Rp ' + Number(nilai).toLocaleString('id-ID');
        const formatRingkas = (nilai) => {
            const n = Number(nilai);
            if (n >= 1000000000) return 'Rp ' + (n / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' M';
            if (n >= 1000000) return 'Rp ' + (n / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
            if (n >= 1000) return 'Rp ' + (n / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb';
            return 'Rp ' + n.toLocaleString('id-ID');
        };

        const labelHarian = @json($labelHarian);
        const dataHarian = @json($dataHarian).map(Number);

        const labelBulanan = @json($labelBulanan);
        const dataBulanan = @json($dataBulanan).map(Number);

        const labelTahunan = @json($labelTahunan);
        const dataTahunan = @json($dataTahunan).map(Number);

        let akumulasi = 0;
        const dataTotal = dataTahunan.map((nilai) => (akumulasi += nilai));

        const sum = (arr) => arr.reduce((a, b) => a + b, 0);

        const configs = {
            harian: {
                title: 'Tren penjualan harian',
                subtitle: '7 hari terakhir dalam rupiah',
                totalLabel: 'Total 7 hari',
                type: 'line',
                labels: labelHarian,
                data: dataHarian,
                totalValue: sum(dataHarian),
                peakValue: Math.max(...dataHarian),
            },
            bulanan: {
                title: 'Penjualan per bulan',
                subtitle: 'Perbandingan 12 bulan terakhir · bulan berjalan disorot',
                totalLabel: 'Total setahun',
                type: 'bar',
                labels: labelBulanan,
                data: dataBulanan,
                totalValue: sum(dataBulanan),
                peakValue: Math.max(...dataBulanan),
            },
            tahunan: {
                title: 'Penjualan per tahun',
                subtitle: 'Perbandingan pendapatan tahunan',
                totalLabel: 'Total semua tahun',
                type: 'bar',
                labels: labelTahunan,
                data: dataTahunan,
                totalValue: sum(dataTahunan),
                peakValue: Math.max(...dataTahunan),
            },
            total: {
                title: 'Akumulasi total penjualan',
                subtitle: 'Pertumbuhan kumulatif dari tahun ke tahun',
                totalLabel: 'Akumulasi akhir',
                type: 'line',
                labels: labelTahunan,
                data: dataTotal,
                totalValue: dataTotal[dataTotal.length - 1] ?? 0,
                peakValue: Math.max(...dataTotal),
            }
        };

        const canvas = document.getElementById('grafikUtama');
        const ctx = canvas.getContext('2d');
        const accent = '#b9382c';
        const neutralBar = '#e4e4e7';

        function buatGradient(context) {
            const g = context.createLinearGradient(0, 0, 0, 300);
            g.addColorStop(0, 'rgba(185, 56, 44, 0.14)');
            g.addColorStop(1, 'rgba(185, 56, 44, 0.0)');
            return g;
        }

        function buatDataset(cfg) {
            if (cfg.type === 'line') {
                return {
                    label: 'Penjualan',
                    data: cfg.data,
                    borderColor: accent,
                    backgroundColor: buatGradient(ctx),
                    borderWidth: 2,
                    fill: true,
                    tension: 0.25,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointHoverBackgroundColor: accent,
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                };
            }

            const lastIdx = cfg.data.length - 1;
            return {
                label: 'Penjualan',
                data: cfg.data,
                backgroundColor: cfg.data.map((_, idx) => (idx === lastIdx ? accent : neutralBar)),
                hoverBackgroundColor: cfg.data.map((_, idx) => (idx === lastIdx ? '#9f2f24' : '#d4d4d8')),
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 36,
            };
        }

        let chartInstance = new Chart(ctx, {
            type: configs.harian.type,
            data: {
                labels: configs.harian.labels,
                datasets: [buatDataset(configs.harian)]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#171717',
                        titleColor: '#a3a3a3',
                        bodyColor: '#ffffff',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        titleFont: { family: 'Instrument Sans, sans-serif', size: 12, weight: '400' },
                        bodyFont: { family: 'ui-monospace, SFMono-Regular, monospace', size: 13, weight: '500' },
                        callbacks: {
                            label: (item) => formatRupiah(item.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#737373',
                            font: { family: 'ui-monospace, SFMono-Regular, monospace', size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(23, 23, 23, 0.06)' },
                        ticks: {
                            color: '#737373',
                            maxTicksLimit: 5,
                            font: { family: 'ui-monospace, SFMono-Regular, monospace', size: 11 },
                            callback: (nilai) => formatRingkas(nilai)
                        }
                    }
                }
            }
        });

        const titleEl = document.getElementById('chart-title');
        const subtitleEl = document.getElementById('chart-subtitle');
        const totalEl = document.getElementById('chart-total');
        const totalLabelEl = document.getElementById('chart-total-label');
        const peakEl = document.getElementById('chart-peak');
        const tabs = document.querySelectorAll('.periode-tab');

        const activeClasses = ['bg-white', 'text-[#171717]', 'shadow-[0_1px_2px_rgba(0,0,0,0.06)]'];
        const inactiveClasses = ['text-[#525252]', 'hover:text-[#171717]'];

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.getAttribute('data-periode');
                const cfg = configs[key];
                if (!cfg) return;

                tabs.forEach((btn) => {
                    const selected = btn === tab;
                    btn.setAttribute('aria-selected', selected ? 'true' : 'false');
                    btn.classList.remove(...activeClasses, ...inactiveClasses);
                    btn.classList.add(...(selected ? activeClasses : inactiveClasses));
                });

                titleEl.textContent = cfg.title;
                subtitleEl.textContent = cfg.subtitle;
                totalEl.textContent = formatRupiah(cfg.totalValue);
                totalLabelEl.textContent = cfg.totalLabel;
                peakEl.textContent = 'Puncak: ' + formatRupiah(cfg.peakValue);

                chartInstance.config.type = cfg.type;
                chartInstance.data.labels = cfg.labels;
                chartInstance.data.datasets = [buatDataset(cfg)];
                chartInstance.update();
            });
        });
    })();
</script>

@endsection