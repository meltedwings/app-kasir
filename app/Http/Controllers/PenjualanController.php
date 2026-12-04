<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\KartuStok;
use App\Models\Penjualan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function index(Request $request): View
    {
        $isOwner = $request->user()->isOwner();
        $search = trim((string) $request->query('search', ''));
        $metode = (string) $request->query('metode', 'all');

        $cols = [
            'id',
            'no_nota',
            'tanggal',
            'pelanggan_id',
            'user_id',
            'metode_bayar',
            'total_jual',
            'bayar',
            'kembalian',
            'catatan',
        ];
        if ($isOwner) {
            $cols[] = 'total_modal';
            $cols[] = 'laba_kotor';
        }

        $query = Penjualan::query()
            ->select($cols)
            ->with(['pelanggan:id,nama,no_hp,tipe', 'user:id,name'])
            ->withSum('details as total_item', 'qty')
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($metode !== '' && $metode !== 'all') {
            $query->where('metode_bayar', $metode);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('no_nota', 'like', $like)
                    ->orWhereHas('pelanggan', fn ($pq) => $pq->where('nama', 'like', $like))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $like));
            });
        }

        $rows = $query->get();

        return view('penjualan.index', [
            'isOwner' => $isOwner,
            'rows'    => $rows,
            'search'  => $search,
            'metode'  => $metode,
        ]);
    }

    public function show(Request $request, Penjualan $penjualan): View|JsonResponse
    {
        $isOwner = $request->user()->isOwner();
        $notaPayload = $this->formatNotaPayload($penjualan, $isOwner);

        if ($request->expectsJson()) {
            return response()->json(['data' => $notaPayload]);
        }

        return view('penjualan.show', [
            'isOwner' => $isOwner,
            'nota'    => $notaPayload,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id'      => ['nullable', 'exists:pelanggan,id'],
            'metode_bayar'      => ['required', 'in:Tunai,Transfer,QRIS,Tempo'],
            'bayar'             => ['nullable', 'integer', 'min:0'],
            'catatan'           => ['nullable', 'string', 'max:500'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.qty'       => ['required', 'integer', 'min:1'],
        ], [
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'items.required'        => 'Minimal 1 barang wajib dimasukkan ke nota.',
            'items.min'             => 'Minimal 1 barang wajib dimasukkan ke nota.',
        ]);

        // Merge duplicate barang_id entries cleanly
        $mergedQty = [];
        foreach ($validated['items'] as $raw) {
            $bid = (int) $raw['barang_id'];
            $mergedQty[$bid] = ($mergedQty[$bid] ?? 0) + (int) $raw['qty'];
        }

        $penjualan = DB::transaction(function () use ($validated, $mergedQty, $request) {
            $totalJual = 0;
            $totalModal = 0;
            $preparedItems = [];

            foreach ($mergedQty as $barangId => $qty) {
                $barang = Barang::lockForUpdate()->findOrFail($barangId);

                if ($barang->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok \"{$barang->nama}\" tidak mencukupi (tersedia {$barang->stok} {$barang->satuan}).",
                    ]);
                }

                $subtotalJual = $barang->harga_jual * $qty;
                $subtotalModal = $barang->harga_beli * $qty;
                $totalJual += $subtotalJual;
                $totalModal += $subtotalModal;

                $preparedItems[] = [
                    'barang'         => $barang,
                    'qty'            => $qty,
                    'subtotal_jual'  => $subtotalJual,
                    'subtotal_modal' => $subtotalModal,
                ];
            }

            $bayar = $validated['metode_bayar'] === 'Tunai'
                ? (int) ($validated['bayar'] ?? 0)
                : $totalJual;

            if ($validated['metode_bayar'] === 'Tunai' && $bayar < $totalJual) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang tunai yang diterima kurang dari total nota.',
                ]);
            }

            $now = now();
            $header = Penjualan::create([
                'no_nota'      => 'TMP-' . Str::uuid(),
                'tanggal'      => $now,
                'pelanggan_id' => $validated['pelanggan_id'] ?? null,
                'user_id'      => $request->user()->id,
                'metode_bayar' => $validated['metode_bayar'],
                'total_jual'   => $totalJual,
                'total_modal'  => $totalModal,
                'laba_kotor'   => $totalJual - $totalModal,
                'bayar'        => $bayar,
                'kembalian'    => max(0, $bayar - $totalJual),
                'catatan'      => trim((string) ($validated['catatan'] ?? '')),
            ]);

            $noNota = sprintf('NJ-%s-%04d', $now->format('Ymd'), $header->id);
            $header->update(['no_nota' => $noNota]);

            foreach ($preparedItems as $item) {
                /** @var Barang $barang */
                $barang = $item['barang'];
                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum - $item['qty'];

                DetailPenjualan::create([
                    'penjualan_id'      => $header->id,
                    'barang_id'         => $barang->id,
                    'qty'               => $item['qty'],
                    'harga_jual_satuan' => $barang->harga_jual,
                    'harga_beli_satuan' => $barang->harga_beli,
                    'subtotal_jual'     => $item['subtotal_jual'],
                    'subtotal_modal'    => $item['subtotal_modal'],
                ]);

                $barang->update(['stok' => $stokSesudah]);

                KartuStok::create([
                    'barang_id'      => $barang->id,
                    'user_id'        => $request->user()->id,
                    'tipe'           => 'KELUAR',
                    'qty_perubahan'  => -$item['qty'],
                    'stok_sebelum'   => $stokSebelum,
                    'stok_sesudah'   => $stokSesudah,
                    'referensi_tipe' => 'PENJUALAN',
                    'referensi_id'   => $header->id,
                    'keterangan'     => "Nota {$noNota}",
                ]);
            }

            return $header;
        });

        $isOwner = $request->user()->isOwner();
        $notaPayload = $this->formatNotaPayload($penjualan, $isOwner);

        if ($request->expectsJson()) {
            return response()->json([
                'data'         => $notaPayload,
                'redirect_url' => route('penjualan.show', $penjualan),
            ], 201);
        }

        return redirect()
            ->route('penjualan.show', $penjualan)
            ->with('success', "Nota {$penjualan->no_nota} berhasil disimpan.");
    }

    private function formatNotaPayload(Penjualan $penjualan, bool $isOwner): array
    {
        $penjualan->load(['pelanggan:id,nama,no_hp,tipe', 'user:id,name', 'details.barang:id,kode_sku,nama,satuan']);

        $payload = [
            'id'             => $penjualan->id,
            'no_nota'        => $penjualan->no_nota,
            'tanggal'        => $penjualan->tanggal,
            'pelanggan_id'   => $penjualan->pelanggan_id,
            'pelanggan_nama' => $penjualan->pelanggan?->nama ?? 'Pembeli Umum',
            'pelanggan_hp'   => $penjualan->pelanggan?->no_hp ?? '-',
            'pelanggan_tipe' => $penjualan->pelanggan?->tipe ?? 'Umum',
            'kasir_nama'     => $penjualan->user?->name ?? '-',
            'metode_bayar'   => $penjualan->metode_bayar,
            'total_jual'     => $penjualan->total_jual,
            'bayar'          => $penjualan->bayar,
            'kembalian'      => $penjualan->kembalian,
            'catatan'        => $penjualan->catatan ?? '',
            'items'          => $penjualan->details->map(function (DetailPenjualan $d) use ($isOwner) {
                $row = [
                    'id'                => $d->id,
                    'barang_id'         => $d->barang_id,
                    'kode_sku'          => $d->barang?->kode_sku ?? '-',
                    'barang_nama'       => $d->barang?->nama ?? '-',
                    'satuan'            => $d->barang?->satuan ?? '',
                    'qty'               => $d->qty,
                    'harga_jual_satuan' => $d->harga_jual_satuan,
                    'subtotal_jual'     => $d->subtotal_jual,
                ];
                if ($isOwner) {
                    $row['harga_beli_satuan'] = $d->harga_beli_satuan;
                    $row['subtotal_modal'] = $d->subtotal_modal;
                }

                return $row;
            })->values()->all(),
        ];

        if ($isOwner) {
            $payload['total_modal'] = $penjualan->total_modal;
            $payload['laba_kotor'] = $penjualan->laba_kotor;
        }

        return $payload;
    }
}
