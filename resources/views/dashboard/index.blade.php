@extends('layouts.app')

@section('title', 'Dashboard - KasirKu')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">
        Dashboard
    </h1>

    <p class="text-sm text-slate-500 mt-1">
        Selamat datang di sistem kasir KasirKu.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

    <div class="bg-white p-5 rounded-x1 border border-slate-200">
        <p class="text-sm text-slate-500">Total Penjualan Hari Ini</p>    
        <h2 class="text-2xl font-bold mt-2">Rp 2.500.000</h2>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Penjualan Bulan Ini</p>
        <h2 class="text-2xl font-bold mt-2">Rp 2.500.000</h2>
    </div>

     <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Penjualan Tahun Ini</p>
        <h2 class="text-2xl font-bold mt-2">Rp 2.500.000</h2>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Seluruh Penjualan</p>
        <h2 class="text-2xl font-bold mt-2">48</h2>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-sm text-slate-500">Jumlah Produk</p>
        <h2 class="text-2xl font-bold mt-2">120</h2>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Pelanggan</p>
        <h2 class="text-2xl font-bold mt-2">85</h2>
    </div>

</div>
<div class="mb-9">
    <h1 class="text-2xl font-bold text-slate-800">
        Grafik Penjualan Perhari
    </h1>
<div class="mb-9">
    <h1 class="text-2xl font-bold text-slate-800">
        Grafik Penjualan Perbulan
    </h1>
<div class="mb-9">
    <h1 class="text-2xl font-bold text-slate-800">
        Grafik Penjualan Pertahun
    </h1>
<div class="mb-9">
    <h1 class="text-2xl font-bold text-slate-800">
        Grafik Total Seluruh Penjualan
    </h1>
@endsection
