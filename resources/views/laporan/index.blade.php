@extends('layouts.app')

@section('title', 'Laporan Laba — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-slate-900">Laporan Laba &amp; Margin (Khusus Owner)</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Rekapitulasi omzet penjualan, modal HPP, dan laba kotor. Tidak dapat diakses oleh Admin Kasir.
            </p>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-2 bg-white border border-slate-300 rounded-lg px-3 py-1.5">
                <input type="date" name="start" value="{{ $start }}" class="text-xs font-mono text-slate-800 focus:outline-none">
                <span class="text-xs text-slate-400">s/d</span>
                <input type="date" name="end" value="{{ $end }}" class="text-xs font-mono text-slate-800 focus:outline-none">
            </div>
            <button type="submit"
                    class="px-3 py-2 text-xs font-semibold bg-slate-900 text-white rounded-lg hover:bg-slate-800 whitespace-nowrap">
                Terapkan
            </button>
            <a href="{{ route('laporan.index', ['start' => now()->subDays(7)->toDateString(), 'end' => now()->toDateString()]) }}"
               class="px-3 py-2 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-50 whitespace-nowrap">
                7 Hari
            </a>
            <a href="{{ route('laporan.index', ['start' => now()->subDays(30)->toDateString(), 'end' => now()->toDateString()]) }}"
               class="px-3 py-2 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-50 whitespace-nowrap">
                30 Hari
            </a>
        </form>
    </div>

    {{-- 4-Column Financial Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Total Omzet Penjualan</div>
            <div class="mt-2 font-mono text-2xl font-bold text-slate-900 tabular-nums">
                {{ Format::rupiah($summary['total_omzet']) }}
            </div>
            <div class="mt-1 text-xs text-slate-500 font-mono tabular-nums">
                {{ $summary['total_transaksi'] }} nota selesai
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Total Modal (HPP Terjual)</div>
            <div class="mt-2 font-mono text-2xl font-bold text-slate-700 tabular-nums">
                {{ Format::rupiah($summary['total_modal']) }}
            </div>
            <div class="mt-1 text-xs text-slate-500">Harga beli barang terjual</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Laba Kotor Bersih</div>
            <div class="mt-2 font-mono text-2xl font-bold text-emerald-700 tabular-nums">
                {{ Format::rupiah($summary['total_laba']) }}
            </div>
            <div class="mt-1 text-xs text-emerald-700 font-mono tabular-nums font-medium">
                Margin rata-rata: {{ $marginPersen }}%
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <div class="text-xs font-medium text-slate-500">Belanja Kulakan Supplier</div>
            <div class="mt-2 font-mono text-2xl font-bold text-slate-900 tabular-nums">
                {{ Format::rupiah($totalPembelian['total_kulakan']) }}
            </div>
            <div class="mt-1 text-xs text-slate-500 font-mono tabular-nums">
                {{ $totalPembelian['jumlah_faktur'] }} faktur masuk
            </div>
        </div>
    </div>

    {{-- Daily Trend --}}
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <h3 class="font-display text-base font-semibold text-slate-900">
                Perbandingan Harian: Omzet vs Laba Kotor
            </h3>
            <div class="flex items-center gap-4 text-xs text-slate-600">
                <span>Batang Atas: Omzet</span>
                <span class="text-emerald-700 font-medium">Batang Hijau: Laba Kotor</span>
            </div>
        </div>
        @if ($dailySeries->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">
                Belum ada transaksi penjualan pada rentang tanggal ini.
            </p>
        @else
            <div class="space-y-3">
                @foreach ($dailySeries as $d)
                    @php
                        $omzetPct = max(4, (int) round(($d['omzet'] / $maxOmzet) * 100));
                        $labaPct = max(2, (int) round(($d['laba'] / $maxOmzet) * 100));
                    @endphp
                    <div class="grid grid-cols-12 items-center gap-3 text-xs">
                        <div class="col-span-3 sm:col-span-2 font-mono text-slate-600">{{ $d['hari'] }}</div>
                        <div class="col-span-5 sm:col-span-6 space-y-1">
                            <div class="h-2.5 bg-slate-100 rounded-sm overflow-hidden">
                                <div class="h-full bg-slate-800 rounded-sm" style="width: {{ $omzetPct }}%"></div>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-sm overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-sm" style="width: {{ $labaPct }}%"></div>
                            </div>
                        </div>
                        <div class="col-span-4 text-right font-mono tabular-nums">
                            <div class="text-slate-900 font-medium">{{ Format::rupiah($d['omzet']) }}</div>
                            <div class="text-emerald-700 font-semibold">+{{ Format::rupiah($d['laba']) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Laba per Kategori --}}
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="font-display text-base font-semibold text-slate-900">Laba per Kategori</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                        <th class="text-left font-medium px-5 py-3">Kategori</th>
                        <th class="text-right font-medium px-4 py-3">Omzet</th>
                        <th class="text-right font-medium px-5 py-3">Laba</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perKategori as $k)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="font-medium text-slate-900">{{ $k->kategori_nama }}</div>
                                <div class="text-xs text-slate-500 font-mono tabular-nums">
                                    {{ (int) $k->total_qty }} unit terjual
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-700 whitespace-nowrap">
                                {{ Format::rupiah($k->omzet) }}
                            </td>
                            <td class="px-5 py-3 text-right font-mono tabular-nums font-semibold text-emerald-700 whitespace-nowrap">
                                {{ Format::rupiah($k->laba) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Laba per Barang --}}
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="font-display text-base font-semibold text-slate-900">Rincian Laba per Barang</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Barang</th>
                            <th class="text-right font-medium px-3 py-3">Terjual</th>
                            <th class="text-right font-medium px-3 py-3">Omzet</th>
                            <th class="text-right font-medium px-3 py-3">Modal</th>
                            <th class="text-right font-medium px-5 py-3">Laba</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($perBarang as $b)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-900">{{ $b->nama }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ $b->kode_sku }}</div>
                                </td>
                                <td class="px-3 py-3 text-right font-mono tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ (int) $b->total_qty }} {{ $b->satuan }}
                                </td>
                                <td class="px-3 py-3 text-right font-mono tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ Format::rupiah($b->omzet) }}
                                </td>
                                <td class="px-3 py-3 text-right font-mono tabular-nums text-slate-500 whitespace-nowrap">
                                    {{ Format::rupiah($b->modal) }}
                                </td>
                                <td class="px-5 py-3 text-right font-mono tabular-nums font-semibold text-emerald-700 whitespace-nowrap">
                                    {{ Format::rupiah($b->laba) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada barang terjual.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
