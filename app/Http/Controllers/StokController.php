<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KartuStok;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StokController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();
        $tab = $request->query('tab', 'barang') === 'kategori' ? 'kategori' : 'barang';
        $search = trim((string) $request->query('search', ''));
        $kategoriFilter = $request->query('kategori_id', 'all');
        $onlyLowStock = $request->boolean('low_stock');

        $barangQuery = Barang::visibleForRole($user->role)
            ->with('kategori:id,nama')
            ->orderBy('nama');

        if ($kategoriFilter !== 'all' && is_numeric($kategoriFilter)) {
            $barangQuery->where('kategori_id', (int) $kategoriFilter);
        }

        if ($onlyLowStock) {
            $barangQuery->whereColumn('stok', '<=', 'stok_min');
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $barangQuery->where(function ($q) use ($like) {
                $q->where('nama', 'like', $like)
                    ->orWhere('kode_sku', 'like', $like)
                    ->orWhereHas('kategori', fn ($kq) => $kq->where('nama', 'like', $like));
            });
        }

        $barangList = $barangQuery->get();
        $kategoriList = Kategori::withCount('barang')->orderBy('nama')->get();

        return view('stok.index', [
            'isOwner'        => $isOwner,
            'tab'            => $tab,
            'search'         => $search,
            'kategoriFilter' => $kategoriFilter,
            'onlyLowStock'   => $onlyLowStock,
            'barangList'     => $barangList,
            'kategoriList'   => $kategoriList,
        ]);
    }

    public function storeBarang(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_sku' => strtoupper(trim((string) $request->input('kode_sku'))),
        ]);

        $validated = $request->validate([
            'kode_sku'    => ['required', 'string', 'max:40', 'unique:barang,kode_sku'],
            'nama'        => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'satuan'      => ['required', 'string', 'max:30'],
            'harga_jual'  => ['required', 'integer', 'min:0'],
            'harga_beli'  => ['required', 'integer', 'min:0'],
            'stok'        => ['nullable', 'integer', 'min:0'],
            'stok_min'    => ['nullable', 'integer', 'min:0'],
        ], [
            'kode_sku.unique' => 'Kode SKU sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $stok = (int) ($validated['stok'] ?? 0);
            $barang = Barang::create([
                'kode_sku'    => $validated['kode_sku'],
                'nama'        => trim($validated['nama']),
                'kategori_id' => $validated['kategori_id'],
                'satuan'      => trim($validated['satuan']),
                'harga_jual'  => (int) $validated['harga_jual'],
                'harga_beli'  => (int) $validated['harga_beli'],
                'stok'        => $stok,
                'stok_min'    => (int) ($validated['stok_min'] ?? 5),
            ]);

            if ($stok > 0) {
                KartuStok::create([
                    'barang_id'      => $barang->id,
                    'user_id'        => $request->user()->id,
                    'tipe'           => 'MASUK',
                    'qty_perubahan'  => $stok,
                    'stok_sebelum'   => 0,
                    'stok_sesudah'   => $stok,
                    'referensi_tipe' => 'STOK_AWAL',
                    'referensi_id'   => $barang->id,
                    'keterangan'     => 'Stok awal master barang',
                ]);
            }
        });

        return redirect()->route('stok.index')->with('success', 'Master barang baru berhasil ditambahkan.');
    }

    public function updateBarang(Request $request, Barang $barang): RedirectResponse
    {
        $request->merge([
            'kode_sku' => strtoupper(trim((string) $request->input('kode_sku'))),
        ]);

        $validated = $request->validate([
            'kode_sku'    => ['required', 'string', 'max:40', Rule::unique('barang', 'kode_sku')->ignore($barang->id)],
            'nama'        => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'satuan'      => ['required', 'string', 'max:30'],
            'harga_jual'  => ['required', 'integer', 'min:0'],
            'harga_beli'  => ['required', 'integer', 'min:0'],
            'stok_min'    => ['required', 'integer', 'min:0'],
        ], [
            'kode_sku.unique' => 'Kode SKU bentrok dengan barang lain.',
        ]);

        $barang->update([
            'kode_sku'    => $validated['kode_sku'],
            'nama'        => trim($validated['nama']),
            'kategori_id' => $validated['kategori_id'],
            'satuan'      => trim($validated['satuan']),
            'harga_jual'  => (int) $validated['harga_jual'],
            'harga_beli'  => (int) $validated['harga_beli'],
            'stok_min'    => (int) $validated['stok_min'],
        ]);

        return redirect()->route('stok.index')->with('success', "Data barang {$barang->nama} berhasil diperbarui.");
    }

    public function destroyBarang(Barang $barang): RedirectResponse
    {
        try {
            $barang->delete();
        } catch (QueryException) {
            return redirect()
                ->route('stok.index')
                ->withErrors(['stok' => 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.']);
        }

        return redirect()->route('stok.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function kartuStok(Barang $barang): JsonResponse
    {
        $rows = KartuStok::query()
            ->with('user:id,name')
            ->where('barang_id', $barang->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn (KartuStok $ks) => [
                'id'             => $ks->id,
                'tipe'           => $ks->tipe,
                'qty_perubahan'  => $ks->qty_perubahan,
                'stok_sebelum'   => $ks->stok_sebelum,
                'stok_sesudah'   => $ks->stok_sesudah,
                'referensi_tipe' => $ks->referensi_tipe,
                'referensi_id'   => $ks->referensi_id,
                'keterangan'     => $ks->keterangan ?? '',
                'created_at'     => $ks->created_at?->toIso8601String(),
                'user_nama'      => $ks->user?->name ?? '-',
            ]);

        return response()->json([
            'barang' => [
                'id'       => $barang->id,
                'kode_sku' => $barang->kode_sku,
                'nama'     => $barang->nama,
                'satuan'   => $barang->satuan,
                'stok'     => $barang->stok,
            ],
            'data' => $rows,
        ]);
    }

    public function storeKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:255', 'unique:kategori,nama'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        Kategori::create([
            'nama'      => trim($validated['nama']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')),
        ]);

        return redirect()->route('stok.index', ['tab' => 'kategori'])->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:255', Rule::unique('kategori', 'nama')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update([
            'nama'      => trim($validated['nama']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')),
        ]);

        return redirect()->route('stok.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyKategori(Kategori $kategori): RedirectResponse
    {
        try {
            $kategori->delete();
        } catch (QueryException) {
            return redirect()
                ->route('stok.index', ['tab' => 'kategori'])
                ->withErrors(['stok' => 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.']);
        }

        return redirect()->route('stok.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil dihapus.');
    }
}
