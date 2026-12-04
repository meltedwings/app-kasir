<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanLabaController extends Controller
{
    public function index(Request $request): View
    {
        $start = (string) $request->query('start', now()->subDays(30)->toDateString());
        $end = (string) $request->query('end', now()->toDateString());

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) {
            $start = now()->subDays(30)->toDateString();
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
            $end = now()->toDateString();
        }
        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        $startAt = $start . ' 00:00:00';
        $endAt = $end . ' 23:59:59';

        $summaryRow = Penjualan::whereBetween('tanggal', [$startAt, $endAt])
            ->selectRaw('
                COUNT(*) as total_transaksi,
                COALESCE(SUM(total_jual), 0) as total_omzet,
                COALESCE(SUM(total_modal), 0) as total_modal,
                COALESCE(SUM(laba_kotor), 0) as total_laba
            ')
            ->first();

        $summary = [
            'total_transaksi' => (int) ($summaryRow->total_transaksi ?? 0),
            'total_omzet'     => (int) ($summaryRow->total_omzet ?? 0),
            'total_modal'     => (int) ($summaryRow->total_modal ?? 0),
            'total_laba'      => (int) ($summaryRow->total_laba ?? 0),
        ];

        $pembelianRow = Pembelian::whereBetween('tanggal', [$startAt, $endAt])
            ->selectRaw('
                COALESCE(SUM(total_beli), 0) as total_kulakan,
                COUNT(*) as jumlah_faktur
            ')
            ->first();

        $totalPembelian = [
            'total_kulakan' => (int) ($pembelianRow->total_kulakan ?? 0),
            'jumlah_faktur' => (int) ($pembelianRow->jumlah_faktur ?? 0),
        ];

        $dailySeries = Penjualan::whereBetween('tanggal', [$startAt, $endAt])
            ->selectRaw('
                DATE(tanggal) as hari,
                COUNT(*) as jumlah_nota,
                COALESCE(SUM(total_jual), 0) as omzet,
                COALESCE(SUM(total_modal), 0) as modal,
                COALESCE(SUM(laba_kotor), 0) as laba
            ')
            ->groupByRaw('DATE(tanggal)')
            ->orderBy('hari', 'asc')
            ->get()
            ->map(fn ($r) => [
                'hari'        => (string) $r->hari,
                'jumlah_nota' => (int) $r->jumlah_nota,
                'omzet'       => (int) $r->omzet,
                'modal'       => (int) $r->modal,
                'laba'        => (int) $r->laba,
            ]);

        $perKategori = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id', '=', 'dp.penjualan_id')
            ->join('barang as b', 'b.id', '=', 'dp.barang_id')
            ->join('kategori as k', 'k.id', '=', 'b.kategori_id')
            ->whereBetween('p.tanggal', [$startAt, $endAt])
            ->groupBy('k.id', 'k.nama')
            ->selectRaw('
                k.id,
                k.nama as kategori_nama,
                COALESCE(SUM(dp.qty), 0) as total_qty,
                COALESCE(SUM(dp.subtotal_jual), 0) as omzet,
                COALESCE(SUM(dp.subtotal_modal), 0) as modal,
                COALESCE(SUM(dp.subtotal_jual - dp.subtotal_modal), 0) as laba
            ')
            ->orderByDesc('laba')
            ->get();

        $perBarang = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id', '=', 'dp.penjualan_id')
            ->join('barang as b', 'b.id', '=', 'dp.barang_id')
            ->whereBetween('p.tanggal', [$startAt, $endAt])
            ->groupBy('b.id', 'b.kode_sku', 'b.nama', 'b.satuan')
            ->selectRaw('
                b.id,
                b.kode_sku,
                b.nama,
                b.satuan,
                COALESCE(SUM(dp.qty), 0) as total_qty,
                COALESCE(SUM(dp.subtotal_jual), 0) as omzet,
                COALESCE(SUM(dp.subtotal_modal), 0) as modal,
                COALESCE(SUM(dp.subtotal_jual - dp.subtotal_modal), 0) as laba
            ')
            ->orderByDesc('laba')
            ->get();

        $marginPersen = $summary['total_omzet'] > 0
            ? number_format(($summary['total_laba'] / $summary['total_omzet']) * 100, 1)
            : '0.0';

        $maxOmzet = max(1, (int) $dailySeries->max('omzet'));

        return view('laporan.index', [
            'start'          => $start,
            'end'            => $end,
            'summary'        => $summary,
            'totalPembelian' => $totalPembelian,
            'dailySeries'    => $dailySeries,
            'perKategori'    => $perKategori,
            'perBarang'      => $perBarang,
            'marginPersen'   => $marginPersen,
            'maxOmzet'       => $maxOmzet,
        ]);
    }
}
