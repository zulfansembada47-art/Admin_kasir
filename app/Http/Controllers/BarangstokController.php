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
        $data = $request -> validate([
            "Kode Barang" => ["required","max:255"],
            "Nama Barang" => ["required", "max:255"],
            "Kategori" => ["required","max:255"],
            "Satuan" => ["required","max:255"],
            "Harga Beli" => ["required","max:255"],
            "Harga Jual" => ["required","max:255"],
            "Stok" => ["required","max:255"],
            "Min Stok" => ["required","max:255"],
            "Status" => ["required","max:255"],
            "Aksi" => ["required","max:255"],
        ]);

        Barang_stok::create($data);
        return redirect()->route('barang-stok');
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
        $data = $request -> validate([
            "Kode Barang" => ["required","max:255"],
            "Nama Barang" => ["required", "max:255"],
            "Kategori" => ["required","max:255"],
            "Satuan" => ["required","max:255"],
            "Harga Beli" => ["required","max:255"],
            "Harga Jual" => ["required","max:255"],
            "Stok" => ["required","max:255"],
            "Min Stok" => ["required","max:255"],
            "Status" => ["required","max:255"],
            "Aksi" => ["required","max:255"],
        ]);
        $barang_stok->update($data);
        return redirect()->route("barang-stok");
    
    }

    public function destroy(Barang_stok $barang_stok)
    {
        $barang_stok->delete();
        return redirect()->route('barang-stok');
    
    }
}

