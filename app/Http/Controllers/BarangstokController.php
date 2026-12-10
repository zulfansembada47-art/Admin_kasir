<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Barang_stok;

class BarangstokController extends Controller
{
    public function index()
    {
        return view('barang-stok.index', [
            'produkList' => Barang_stok::latest()->get(),
        ]);
    }

    public function create()
    {
        return view("barang-stok.create");
    }
    
    public function store(Request $request)
    {
    $data = $request->validate([
        'kode_barang' => ['required', 'max:255', 'unique:barang_stok,kode_barang'],
        'nama_barang' => ['required', 'max:255'],
        'kategori'    => ['required', 'max:255'],
        'satuan'      => ['required', 'max:255'],
        'harga_beli'  => ['required', 'integer', 'min:0'],
        'harga_jual'  => ['required', 'integer', 'min:0'],
        'stok'        => ['required', 'integer', 'min:0'],
        'min_stok'    => ['required', 'integer', 'min:0'],
        'status'      => ['required', 'in:tersedia,habis,nonaktif'],
    ]);

    Barang_stok::create($data);

    return redirect()->route('barang-stok')
        ->with('pesan-sukses', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang_stok $barang_stok)
    {
        return view('barang-stok.edit',[
            "barang" => $barang_stok,

        ]); 
    }

    public function show(string $id)
    {
        return 'detail barang'.$id;
    }

    public function update(Request $request, Barang_stok $barang_stok)
    {
    $data = $request->validate([
        'kode_barang' => ['required', 'max:255', 'unique:barang_stok,kode_barang,' . $barang_stok->id],
        'nama_barang' => ['required', 'max:255'],
        'kategori'    => ['required', 'max:255'],
        'satuan'      => ['required', 'max:255'],
        'harga_beli'  => ['required', 'integer', 'min:0'],
        'harga_jual'  => ['required', 'integer', 'min:0'],
        'stok'        => ['required', 'integer', 'min:0'],
        'min_stok'    => ['required', 'integer', 'min:0'],
        'status'      => ['required', 'in:tersedia,habis,nonaktif'],
    ]);

    $barang_stok->update($data);

    return redirect()->route('barang-stok')
        ->with('pesan-sukses', 'Barang berhasil diperbarui');
    }

    public function destroy(Barang_stok $barang_stok)
    {
        $barang_stok->delete();
        return redirect()->route('barang-stok');
    
    }
}

