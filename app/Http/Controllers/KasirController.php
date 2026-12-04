<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $barangList = Barang::visibleForRole($user->role)
            ->with('kategori:id,nama')
            ->orderBy('nama')
            ->get()
            ->map(function (Barang $b) {
                return [
                    'id'            => $b->id,
                    'kode_sku'      => $b->kode_sku,
                    'nama'          => $b->nama,
                    'kategori_id'   => $b->kategori_id,
                    'kategori_nama' => $b->kategori?->nama ?? '-',
                    'satuan'        => $b->satuan,
                    'harga_jual'    => $b->harga_jual,
                    'stok'          => $b->stok,
                    'stok_min'      => $b->stok_min,
                ];
            });

        $kategoriList = Kategori::orderBy('nama')->get(['id', 'nama']);
        $pelangganList = Pelanggan::orderBy('nama')->get(['id', 'nama', 'no_hp', 'tipe']);

        return view('kasir.index', [
            'isOwner'       => $isOwner,
            'barangList'    => $barangList,
            'kategoriList'  => $kategoriList,
            'pelangganList' => $pelangganList,
        ]);
    }
}
