<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPembelian;
use App\Models\KartuStok;
use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PembelianController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $cols = ['id', 'no_faktur', 'tanggal', 'supplier_id', 'user_id', 'catatan'];
        if ($isOwner) {
            $cols[] = 'total_beli';
        }

        $riwayat = Pembelian::query()
            ->select($cols)
            ->with(['supplier:id,nama', 'user:id,name'])
            ->withSum('details as total_qty', 'qty')
            ->withCount('details as jumlah_jenis')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $barangList = Barang::visibleForRole($user->role)
            ->orderBy('nama')
            ->get();

        $supplierList = Supplier::orderBy('nama')->get(['id', 'nama', 'kontak_person', 'no_hp']);

        return view('pembelian.index', [
            'isOwner'      => $isOwner,
            'riwayat'      => $riwayat,
            'barangList'   => $barangList,
            'supplierList' => $supplierList,
        ]);
    }

    public function show(Request $request, Pembelian $pembelian): JsonResponse|View
    {
        $isOwner = $request->user()->isOwner();
        $pembelian->load(['supplier:id,nama', 'user:id,name', 'details.barang:id,kode_sku,nama,satuan']);

        $payload = [
            'id'            => $pembelian->id,
            'no_faktur'     => $pembelian->no_faktur,
            'tanggal'       => $pembelian->tanggal,
            'supplier_nama' => $pembelian->supplier?->nama ?? '-',
            'user_nama'     => $pembelian->user?->name ?? '-',
            'catatan'       => $pembelian->catatan ?? '',
            'items'         => $pembelian->details->map(function (DetailPembelian $d) use ($isOwner) {
                $row = [
                    'id'          => $d->id,
                    'barang_id'   => $d->barang_id,
                    'kode_sku'    => $d->barang?->kode_sku ?? '-',
                    'barang_nama' => $d->barang?->nama ?? '-',
                    'satuan'      => $d->barang?->satuan ?? '',
                    'qty'         => $d->qty,
                ];
                if ($isOwner) {
                    $row['harga_beli_satuan'] = $d->harga_beli_satuan;
                    $row['subtotal_beli'] = $d->subtotal_beli;
                }

                return $row;
            })->values()->all(),
        ];

        if ($isOwner) {
            $payload['total_beli'] = $pembelian->total_beli;
        }

        if ($request->expectsJson()) {
            return response()->json(['data' => $payload]);
        }

        return view('pembelian.show', [
            'isOwner'   => $isOwner,
            'pembelian' => $payload,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $isOwner = $request->user()->isOwner();

        $validated = $request->validate([
            'supplier_id'               => ['required', 'integer', 'exists:supplier,id'],
            'catatan'                   => ['nullable', 'string', 'max:500'],
            'update_harga_beli'         => ['nullable', 'boolean'],
            'items'                     => ['required', 'array', 'min:1'],
            'items.*.barang_id'         => ['required', 'integer', 'exists:barang,id'],
            'items.*.qty'               => ['required', 'integer', 'min:1'],
            'items.*.harga_beli_satuan' => ['nullable', 'integer', 'min:0'],
        ], [
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'items.required'       => 'Minimal 1 barang masuk wajib diisi.',
            'items.min'            => 'Minimal 1 barang masuk wajib diisi.',
        ]);

        $updateMasterCost = $isOwner && $request->boolean('update_harga_beli');

        $pembelian = DB::transaction(function () use ($validated, $request, $isOwner, $updateMasterCost) {
            $totalBeli = 0;
            $prepared = [];
            $lockedBarang = [];

            foreach ($validated['items'] as $row) {
                $bid = (int) $row['barang_id'];
                if (!isset($lockedBarang[$bid])) {
                    $lockedBarang[$bid] = Barang::lockForUpdate()->findOrFail($bid);
                }
                /** @var Barang $barang */
                $barang = $lockedBarang[$bid];

                // Kasir tidak boleh mengisi atau mengubah harga_beli; pakai modal tersimpan di DB
                $hargaBeli = ($isOwner && isset($row['harga_beli_satuan']))
                    ? (int) $row['harga_beli_satuan']
                    : $barang->harga_beli;

                $qty = (int) $row['qty'];
                $subtotal = $hargaBeli * $qty;
                $totalBeli += $subtotal;

                $prepared[] = [
                    'barang'     => $barang,
                    'qty'        => $qty,
                    'harga_beli' => $hargaBeli,
                    'subtotal'   => $subtotal,
                ];
            }

            $now = now();
            $header = Pembelian::create([
                'no_faktur'   => 'TMP-' . Str::uuid(),
                'tanggal'     => $now,
                'supplier_id' => $validated['supplier_id'],
                'user_id'     => $request->user()->id,
                'total_beli'  => $totalBeli,
                'catatan'     => trim((string) ($validated['catatan'] ?? '')),
            ]);

            $noFaktur = sprintf('PB-%s-%04d', $now->format('Ymd'), $header->id);
            $header->update(['no_faktur' => $noFaktur]);

            foreach ($prepared as $item) {
                /** @var Barang $barang */
                $barang = $item['barang'];
                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum + $item['qty'];

                DetailPembelian::create([
                    'pembelian_id'      => $header->id,
                    'barang_id'         => $barang->id,
                    'qty'               => $item['qty'],
                    'harga_beli_satuan' => $item['harga_beli'],
                    'subtotal_beli'     => $item['subtotal'],
                ]);

                $barang->stok = $stokSesudah;
                if ($updateMasterCost) {
                    $barang->harga_beli = $item['harga_beli'];
                }
                $barang->save();

                KartuStok::create([
                    'barang_id'      => $barang->id,
                    'user_id'        => $request->user()->id,
                    'tipe'           => 'MASUK',
                    'qty_perubahan'  => $item['qty'],
                    'stok_sebelum'   => $stokSebelum,
                    'stok_sesudah'   => $stokSesudah,
                    'referensi_tipe' => 'PEMBELIAN',
                    'referensi_id'   => $header->id,
                    'keterangan'     => "Faktur {$noFaktur}",
                ]);
            }

            return $header;
        });

        if (!$isOwner) {
            $pembelian->makeHidden(['total_beli']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'data' => [
                    'id'        => $pembelian->id,
                    'no_faktur' => $pembelian->no_faktur,
                ],
            ], 201);
        }

        return redirect()
            ->route('pembelian.index')
            ->with('success', "Barang masuk tersimpan ({$pembelian->no_faktur}). Stok gudang otomatis bertambah.");
    }
}
