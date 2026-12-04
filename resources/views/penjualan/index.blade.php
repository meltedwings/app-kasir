@extends('layouts.app')

@section('title', 'Riwayat Penjualan — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="space-y-5">
    <div>
        <h2 class="font-display text-xl font-bold text-slate-900">Riwayat Penjualan</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            Daftar seluruh nota penjualan yang tercatat. Klik detail untuk melihat barang dan mencetak ulang nota.
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <form method="GET" action="{{ route('penjualan.index') }}"
              class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-md flex gap-2">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari No. Nota, nama pelanggan, atau kasir..."
                           class="w-full pl-10 pr-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                </div>
                <input type="hidden" name="metode" value="{{ $metode }}">
                <button type="submit"
                        class="px-3.5 py-2 text-xs font-semibold bg-slate-900 text-white rounded-lg hover:bg-slate-800 whitespace-nowrap">
                    Cari
                </button>
            </div>

            <div class="flex items-center gap-1.5 overflow-x-auto">
                @foreach (['all' => 'Semua Metode', 'Tunai' => 'Tunai', 'Transfer' => 'Transfer', 'QRIS' => 'QRIS', 'Tempo' => 'Tempo'] as $val => $label)
                    <a href="{{ route('penjualan.index', array_filter(['search' => $search, 'metode' => $val])) }}"
                       class="px-3 py-1.5 text-xs font-medium rounded-lg whitespace-nowrap shrink-0 transition-colors {{ $metode === $val ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                        <th class="text-left font-medium px-5 py-3">No. Nota &amp; Tanggal</th>
                        <th class="text-left font-medium px-4 py-3">Pelanggan</th>
                        <th class="text-left font-medium px-4 py-3">Kasir</th>
                        <th class="text-left font-medium px-4 py-3">Metode</th>
                        <th class="text-right font-medium px-4 py-3">Unit</th>
                        <th class="text-right font-medium px-4 py-3">Total Jual</th>
                        @if ($isOwner)
                            <th class="text-right font-medium px-4 py-3">Modal</th>
                            <th class="text-right font-medium px-4 py-3">Laba</th>
                        @endif
                        <th class="text-right font-medium px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rows as $r)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3">
                                <div class="font-mono font-semibold text-slate-900">{{ $r->no_nota }}</div>
                                <div class="text-xs text-slate-500">{{ Format::tanggal($r->tanggal) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $r->pelanggan?->nama ?? 'Pembeli Umum' }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $r->pelanggan?->tipe ?? 'Umum' }} · <span class="font-mono">{{ $r->pelanggan?->no_hp ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $r->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs font-medium text-slate-700">{{ $r->metode_bayar }}</td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-700">
                                {{ (int) ($r->total_item ?? 0) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                                {{ Format::rupiah($r->total_jual) }}
                            </td>
                            @if ($isOwner)
                                <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-600 whitespace-nowrap">
                                    {{ Format::rupiah($r->total_modal) }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono tabular-nums font-semibold text-emerald-700 whitespace-nowrap">
                                    {{ Format::rupiah($r->laba_kotor) }}
                                </td>
                            @endif
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('penjualan.show', $r) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isOwner ? 9 : 7 }}" class="px-5 py-8 text-center text-slate-500">
                                Tidak ada nota penjualan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
