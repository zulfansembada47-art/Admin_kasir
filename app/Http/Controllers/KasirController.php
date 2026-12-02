<?php

namespace App\Http\Controllers;

use App\Models\Barang_stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index()
    {
        $barangList = Barang_stok::where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('kasir.index', [
            'barangList' => $barangList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'       => ['required', 'array', 'min:1'],
            'items.*.id'  => ['required', 'integer', 'exists:barang_stok,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'bayar'       => ['required', 'integer', 'min:0'],
        ]);

        $ringkasan = DB::transaction(function () use ($validated) {
            $total = 0;

            foreach ($validated['items'] as $item) {
                $barang = Barang_stok::lockForUpdate()->findOrFail($item['id']);

                if ($barang->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$barang->nama_barang} tidak mencukupi (tersisa {$barang->stok}).",
                    ]);
                }

                $total += $barang->harga_jual * $item['qty'];
                $sisaStok = $barang->stok - $item['qty'];

                $barang->update([
                    'stok'   => $sisaStok,
                    'status' => $sisaStok === 0 ? 'habis' : $barang->status,
                ]);
            }

            if ($validated['bayar'] < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Nominal bayar kurang dari total belanja.',
                ]);
            }

            return [
                'total'     => $total,
                'kembalian' => $validated['bayar'] - $total,
            ];
        });

        return redirect()
            ->route('kasir')
            ->with(
                'pesan-sukses',
                'Transaksi berhasil · Total Rp ' . number_format($ringkasan['total'], 0, ',', '.')
                . ' · Kembalian Rp ' . number_format($ringkasan['kembalian'], 0, ',', '.')
            );
    }
}
