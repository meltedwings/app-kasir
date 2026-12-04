<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganSupplierController extends Controller
{
    public function index(Request $request): View
    {
        $isOwner = $request->user()->isOwner();
        $tab = $request->query('tab', 'pelanggan') === 'supplier' ? 'supplier' : 'pelanggan';
        $search = trim((string) $request->query('search', ''));

        $pelangganQuery = Pelanggan::query()
            ->withCount('penjualan as jumlah_transaksi')
            ->withSum('penjualan as total_belanja', 'total_jual')
            ->orderBy('nama');

        $supplierQuery = Supplier::query()->orderBy('nama');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $pelangganQuery->where(function ($q) use ($like) {
                $q->where('nama', 'like', $like)
                    ->orWhere('no_hp', 'like', $like)
                    ->orWhere('tipe', 'like', $like);
            });
            $supplierQuery->where(function ($q) use ($like) {
                $q->where('nama', 'like', $like)
                    ->orWhere('no_hp', 'like', $like)
                    ->orWhere('kontak_person', 'like', $like);
            });
        }

        return view('pelanggan-supplier.index', [
            'isOwner'       => $isOwner,
            'tab'           => $tab,
            'search'        => $search,
            'pelangganList' => $pelangganQuery->get(),
            'supplierList'  => $supplierQuery->get(),
        ]);
    }

    public function storePelanggan(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'nama'   => ['required', 'string', 'max:255'],
            'no_hp'  => ['required', 'string', 'max:30'],
            'tipe'   => ['nullable', 'in:Tukang,Kontraktor,Umum'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        $pelanggan = Pelanggan::create([
            'nama'   => trim($validated['nama']),
            'no_hp'  => trim($validated['no_hp']),
            'tipe'   => $validated['tipe'] ?? 'Tukang',
            'alamat' => trim((string) ($validated['alamat'] ?? '')),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['data' => $pelanggan], 201);
        }

        return redirect()
            ->route('mitra.index', ['tab' => 'pelanggan'])
            ->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function updatePelanggan(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $validated = $request->validate([
            'nama'   => ['required', 'string', 'max:255'],
            'no_hp'  => ['required', 'string', 'max:30'],
            'tipe'   => ['required', 'in:Tukang,Kontraktor,Umum'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        $pelanggan->update([
            'nama'   => trim($validated['nama']),
            'no_hp'  => trim($validated['no_hp']),
            'tipe'   => $validated['tipe'],
            'alamat' => trim((string) ($validated['alamat'] ?? '')),
        ]);

        return redirect()
            ->route('mitra.index', ['tab' => 'pelanggan'])
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroyPelanggan(Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->delete();

        return redirect()
            ->route('mitra.index', ['tab' => 'pelanggan'])
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function storeSupplier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'no_hp'         => ['required', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
        ]);

        Supplier::create([
            'nama'          => trim($validated['nama']),
            'kontak_person' => trim((string) ($validated['kontak_person'] ?? '')),
            'no_hp'         => trim($validated['no_hp']),
            'alamat'        => trim((string) ($validated['alamat'] ?? '')),
        ]);

        return redirect()
            ->route('mitra.index', ['tab' => 'supplier'])
            ->with('success', 'Supplier baru berhasil ditambahkan.');
    }

    public function updateSupplier(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'no_hp'         => ['required', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
        ]);

        $supplier->update([
            'nama'          => trim($validated['nama']),
            'kontak_person' => trim((string) ($validated['kontak_person'] ?? '')),
            'no_hp'         => trim($validated['no_hp']),
            'alamat'        => trim((string) ($validated['alamat'] ?? '')),
        ]);

        return redirect()
            ->route('mitra.index', ['tab' => 'supplier'])
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroySupplier(Supplier $supplier): RedirectResponse
    {
        try {
            $supplier->delete();
        } catch (QueryException) {
            return redirect()
                ->route('mitra.index', ['tab' => 'supplier'])
                ->withErrors(['mitra' => 'Supplier tidak dapat dihapus karena masih memiliki riwayat pembelian.']);
        }

        return redirect()
            ->route('mitra.index', ['tab' => 'supplier'])
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
