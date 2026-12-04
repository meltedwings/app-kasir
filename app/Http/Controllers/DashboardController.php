<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $startToday = now()->startOfDay()->format('Y-m-d H:i:s');
        $endToday = now()->endOfDay()->format('Y-m-d H:i:s');

        $todaySales = Penjualan::whereBetween('tanggal', [$startToday, $endToday])
            ->selectRaw('
                COUNT(*) as transaksi_hari_ini,
                COALESCE(SUM(total_jual), 0) as omzet_hari_ini,
                COALESCE(SUM(total_modal), 0) as modal_hari_ini,
                COALESCE(SUM(laba_kotor), 0) as laba_hari_ini
            ')
            ->first();

        $stockStats = Barang::query()
            ->selectRaw('
                COUNT(*) as total_barang,
                SUM(CASE WHEN stok <= stok_min THEN 1 ELSE 0 END) as barang_menipis,
                COALESCE(SUM(stok * harga_jual), 0) as nilai_stok_jual,
                COALESCE(SUM(stok * harga_beli), 0) as nilai_stok_modal
            ')
            ->first();

        $lowStockItems = Barang::visibleForRole($user->role)
            ->with('kategori:id,nama')
            ->whereColumn('stok', '<=', 'stok_min')
            ->orderByRaw('(stok - stok_min) ASC')
            ->orderBy('nama')
            ->limit(8)
            ->get();

        $recentCols = ['id', 'no_nota', 'tanggal', 'pelanggan_id', 'user_id', 'metode_bayar', 'total_jual'];
        if ($isOwner) {
            $recentCols[] = 'laba_kotor';
        }

        $recentPenjualan = Penjualan::query()
            ->select($recentCols)
            ->with(['pelanggan:id,nama', 'user:id,name'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('dashboard.index', [
            'isOwner'            => $isOwner,
            'transaksiHariIni'   => (int) ($todaySales->transaksi_hari_ini ?? 0),
            'omzetHariIni'       => (int) ($todaySales->omzet_hari_ini ?? 0),
            'modalHariIni'       => $isOwner ? (int) ($todaySales->modal_hari_ini ?? 0) : null,
            'labaHariIni'        => $isOwner ? (int) ($todaySales->laba_hari_ini ?? 0) : null,
            'totalBarang'        => (int) ($stockStats->total_barang ?? 0),
            'barangMenipis'      => (int) ($stockStats->barang_menipis ?? 0),
            'nilaiStokModal'     => $isOwner ? (int) ($stockStats->nilai_stok_modal ?? 0) : null,
            'nilaiStokJual'      => $isOwner ? (int) ($stockStats->nilai_stok_jual ?? 0) : null,
            'lowStockItems'      => $lowStockItems,
            'recentPenjualan'    => $recentPenjualan,
        ]);
    }
}
