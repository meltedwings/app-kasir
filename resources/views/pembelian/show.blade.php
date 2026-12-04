@extends('layouts.app')

@section('title', 'Faktur ' . $pembelian['no_faktur'] . ' — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="max-w-2xl mx-auto space-y-4">
    <a href="{{ route('pembelian.index') }}"
       class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg">
        ← Kembali ke Barang Masuk
    </a>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="font-display text-base font-bold text-slate-900">Detail Barang Masuk</h3>
            <p class="text-xs text-slate-500 font-mono">
                {{ $pembelian['no_faktur'] }} · {{ $pembelian['supplier_nama'] }}
            </p>
        </div>
        <div class="p-6 space-y-4">
            <div class="text-xs text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                <span>Tanggal: {{ Format::tanggal($pembelian['tanggal']) }}</span>
                <span>Penerima: {{ $pembelian['user_nama'] }}</span>
            </div>
            <table class="w-full text-sm border border-slate-200 rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500">
                        <th class="text-left font-medium px-3 py-2">Barang</th>
                        <th class="text-right font-medium px-3 py-2">Qty Masuk</th>
                        @if ($isOwner)
                            <th class="text-right font-medium px-3 py-2">Harga Beli</th>
                            <th class="text-right font-medium px-3 py-2">Subtotal</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pembelian['items'] as $it)
                        <tr>
                            <td class="px-3 py-2">
                                <div class="font-medium text-slate-900">{{ $it['barang_nama'] }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $it['kode_sku'] }}</div>
                            </td>
                            <td class="px-3 py-2 text-right font-mono tabular-nums">
                                +{{ $it['qty'] }} {{ $it['satuan'] }}
                            </td>
                            @if ($isOwner)
                                <td class="px-3 py-2 text-right font-mono tabular-nums">
                                    {{ Format::rupiah($it['harga_beli_satuan'] ?? 0) }}
                                </td>
                                <td class="px-3 py-2 text-right font-mono tabular-nums font-medium">
                                    {{ Format::rupiah($it['subtotal_beli'] ?? 0) }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($isOwner && isset($pembelian['total_beli']))
                <div class="flex justify-between items-center pt-2 border-t border-slate-200 font-semibold text-sm">
                    <span>Total Nilai Pembelian</span>
                    <span class="font-mono tabular-nums">{{ Format::rupiah($pembelian['total_beli']) }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
