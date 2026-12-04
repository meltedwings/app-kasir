@extends('layouts.app')

@section('title', 'Nota ' . $nota['no_nota'] . ' — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="max-w-xl mx-auto space-y-4">
    <div class="no-print flex items-center justify-between gap-3">
        <a href="{{ route('penjualan.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg">
            ← Kembali ke Riwayat
        </a>
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
            <span>Cetak Nota</span>
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-6 text-sm space-y-5">
        <div class="text-center pb-4 border-b border-dashed border-slate-300">
            <div class="font-display text-lg font-bold text-slate-900">TB. KARYA MANDIRI</div>
            <div class="text-xs text-slate-500 mt-0.5">
                Material Bangunan, Besi, Cat &amp; Sanitasi
            </div>
            <div class="text-xs text-slate-500 font-mono mt-2">
                {{ $nota['no_nota'] }} · {{ Format::tanggal($nota['tanggal']) }}
            </div>
        </div>

        <div class="grid grid-cols-2 gap-y-1.5 text-xs">
            <span class="text-slate-500">Pelanggan</span>
            <span class="text-right font-medium text-slate-900">{{ $nota['pelanggan_nama'] }}</span>
            <span class="text-slate-500">No. HP</span>
            <span class="text-right font-mono text-slate-700">{{ $nota['pelanggan_hp'] }}</span>
            <span class="text-slate-500">Kasir</span>
            <span class="text-right text-slate-700">{{ $nota['kasir_nama'] }}</span>
            <span class="text-slate-500">Pembayaran</span>
            <span class="text-right font-medium text-slate-900">{{ $nota['metode_bayar'] }}</span>
        </div>

        <div class="border-t border-b border-dashed border-slate-300 py-3">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-slate-500 border-b border-slate-200">
                        <th class="text-left pb-2 font-medium">Barang</th>
                        <th class="text-right pb-2 font-medium">Qty</th>
                        <th class="text-right pb-2 font-medium">Harga</th>
                        <th class="text-right pb-2 font-medium">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($nota['items'] as $item)
                        <tr>
                            <td class="py-2 pr-2">
                                <div class="font-medium text-slate-900">{{ $item['barang_nama'] }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $item['kode_sku'] }}</div>
                            </td>
                            <td class="py-2 text-right font-mono tabular-nums whitespace-nowrap">
                                {{ $item['qty'] }} {{ $item['satuan'] }}
                            </td>
                            <td class="py-2 text-right font-mono tabular-nums whitespace-nowrap">
                                {{ Format::rupiah($item['harga_jual_satuan']) }}
                            </td>
                            <td class="py-2 text-right font-mono tabular-nums font-medium text-slate-900 whitespace-nowrap">
                                {{ Format::rupiah($item['subtotal_jual']) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-1.5 text-sm">
            <div class="flex justify-between font-semibold text-slate-900">
                <span>Total Belanja</span>
                <span class="font-mono tabular-nums">{{ Format::rupiah($nota['total_jual']) }}</span>
            </div>
            <div class="flex justify-between text-xs text-slate-600">
                <span>Bayar ({{ $nota['metode_bayar'] }})</span>
                <span class="font-mono tabular-nums">{{ Format::rupiah($nota['bayar']) }}</span>
            </div>
            <div class="flex justify-between text-xs text-slate-600">
                <span>Kembalian</span>
                <span class="font-mono tabular-nums">{{ Format::rupiah($nota['kembalian']) }}</span>
            </div>
            @if ($isOwner && isset($nota['laba_kotor']))
                <div class="pt-2 mt-2 border-t border-slate-200 flex justify-between text-xs text-emerald-700 font-medium">
                    <span>Estimasi Laba Kotor (Khusus Owner)</span>
                    <span class="font-mono tabular-nums">{{ Format::rupiah($nota['laba_kotor']) }}</span>
                </div>
            @endif
        </div>

        @if (!empty($nota['catatan']))
            <div class="text-xs text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
                Catatan: {{ $nota['catatan'] }}
            </div>
        @endif
    </div>
</div>
@endsection
