@extends('layouts.app')

@section('title', 'Ringkasan Operasional — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-slate-900">Ringkasan Operasional</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau penjualan hari ini, kondisi stok material, dan transaksi terbaru.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('pembelian.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors whitespace-nowrap">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16h6"/><path d="M19 13v6"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg>
                <span>Input Barang Masuk</span>
            </a>
            <a href="{{ route('kasir.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-lg transition-colors whitespace-nowrap">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                <span>Buka Kasir</span>
            </a>
        </div>
    </div>

    {{-- KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Omzet Hari Ini</div>
            <div class="mt-2 font-mono text-2xl font-bold text-slate-900 tabular-nums">
                {{ Format::rupiah($omzetHariIni) }}
            </div>
            <div class="mt-1 text-xs text-slate-500 font-mono tabular-nums">
                {{ $transaksiHariIni }} nota tercatat
            </div>
        </div>

        @if ($isOwner)
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="text-xs font-medium text-slate-500">Laba Kotor Hari Ini</div>
                <div class="mt-2 font-mono text-2xl font-bold text-emerald-700 tabular-nums">
                    {{ Format::rupiah($labaHariIni) }}
                </div>
                <div class="mt-1 text-xs text-slate-500 font-mono tabular-nums">
                    Modal HPP: {{ Format::rupiah($modalHariIni) }}
                </div>
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="text-xs font-medium text-slate-500">Nota Hari Ini</div>
                <div class="mt-2 font-mono text-2xl font-bold text-slate-900 tabular-nums">
                    {{ $transaksiHariIni }}
                </div>
                <div class="mt-1 text-xs text-slate-500">Transaksi keluar tercatat</div>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Total Jenis Material</div>
            <div class="mt-2 font-mono text-2xl font-bold text-slate-900 tabular-nums">
                {{ $totalBarang }}
            </div>
            <div class="mt-1 text-xs text-slate-500">SKU aktif di gudang</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Perlu Restock</div>
            <div class="mt-2 font-mono text-2xl font-bold text-amber-700 tabular-nums">
                {{ $barangMenipis }}
            </div>
            <div class="mt-1 text-xs text-slate-500">Item di bawah batas stok minimum</div>
        </div>
    </div>

    @if ($isOwner)
        <div class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-6">
                <div>
                    <div class="text-xs text-slate-500">Estimasi Nilai Aset Gudang (Modal)</div>
                    <div class="font-mono text-lg font-bold text-slate-900 tabular-nums mt-0.5">
                        {{ Format::rupiah($nilaiStokModal) }}
                    </div>
                </div>
                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                <div>
                    <div class="text-xs text-slate-500">Potensi Nilai Jual Stok</div>
                    <div class="font-mono text-lg font-bold text-slate-900 tabular-nums mt-0.5">
                        {{ Format::rupiah($nilaiStokJual) }}
                    </div>
                </div>
            </div>
            <a href="{{ route('laporan.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800 whitespace-nowrap">
                <span>Buka Laporan Laba</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Sales --}}
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-display text-base font-semibold text-slate-900">Penjualan Terbaru</h3>
                <a href="{{ route('penjualan.index') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 whitespace-nowrap">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Nota &amp; Pelanggan</th>
                            <th class="text-left font-medium px-4 py-3">Metode</th>
                            <th class="text-right font-medium px-5 py-3">Total Jual</th>
                            @if ($isOwner)
                                <th class="text-right font-medium px-5 py-3">Laba</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentPenjualan as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-900">{{ $row->pelanggan?->nama ?? 'Pembeli Umum' }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        <a href="{{ route('penjualan.show', $row) }}" class="font-mono hover:underline">{{ $row->no_nota }}</a>
                                        <span class="mx-1.5" aria-hidden="true">·</span>
                                        <span>{{ Format::tanggal($row->tanggal) }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-700">{{ $row->metode_bayar }}</td>
                                <td class="px-5 py-3 text-right font-mono tabular-nums font-medium text-slate-900 whitespace-nowrap">
                                    {{ Format::rupiah($row->total_jual) }}
                                </td>
                                @if ($isOwner)
                                    <td class="px-5 py-3 text-right font-mono tabular-nums font-medium text-emerald-700 whitespace-nowrap">
                                        {{ Format::rupiah($row->laba_kotor ?? 0) }}
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isOwner ? 4 : 3 }}" class="px-5 py-8 text-center text-slate-500">
                                    Belum ada transaksi penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-display text-base font-semibold text-slate-900">Peringatan Stok Menipis</h3>
                <a href="{{ route('stok.index', ['low_stock' => 1]) }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 whitespace-nowrap">
                    Kelola Stok
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($lowStockItems as $item)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-slate-900 truncate">{{ $item->nama }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <span class="font-mono">{{ $item->kode_sku }}</span>
                                <span class="mx-1.5" aria-hidden="true">·</span>
                                <span>{{ $item->kategori?->nama ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 font-mono tabular-nums">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                <span>{{ $item->stok }} {{ $item->satuan }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 font-mono tabular-nums">
                                Min: {{ $item->stok_min }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        Seluruh stok material dalam batas aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
