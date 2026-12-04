@extends('layouts.app')

@section('title', 'Pelanggan & Supplier — TB. Karya Mandiri')

@section('content')
@php use App\Support\Format; @endphp
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-slate-900">Pelanggan &amp; Supplier</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Daftar kontak tukang dan kontraktor langganan beserta data pemasok material.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <div class="flex items-center p-1 bg-slate-200/70 rounded-lg">
                <a href="{{ route('mitra.index', ['tab' => 'pelanggan', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-md whitespace-nowrap {{ $tab === 'pelanggan' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                    Pelanggan ({{ $pelangganList->count() }})
                </a>
                <a href="{{ route('mitra.index', ['tab' => 'supplier', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-md whitespace-nowrap {{ $tab === 'supplier' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                    Supplier ({{ $supplierList->count() }})
                </a>
            </div>

            @if ($tab === 'pelanggan')
                <button type="button" onclick="openNewPelModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg whitespace-nowrap">
                    <span>+ Tambah Pelanggan</span>
                </button>
            @elseif ($isOwner)
                <button type="button" onclick="openNewSupModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg whitespace-nowrap">
                    <span>+ Tambah Supplier</span>
                </button>
            @endif
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <form method="GET" action="{{ route('mitra.index') }}" class="p-4 border-b border-slate-200 flex gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="{{ $tab === 'pelanggan' ? 'Cari nama tukang / kontraktor / no HP...' : 'Cari nama supplier / kontak...' }}"
                       class="w-full pl-10 pr-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
            </div>
            <button type="submit" class="px-3.5 py-2 text-xs font-semibold bg-slate-900 text-white rounded-lg hover:bg-slate-800">
                Cari
            </button>
        </form>

        @if ($tab === 'pelanggan')
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Nama Pelanggan</th>
                            <th class="text-left font-medium px-4 py-3">Jenis</th>
                            <th class="text-left font-medium px-4 py-3">No. HP / WhatsApp</th>
                            <th class="text-left font-medium px-4 py-3">Alamat</th>
                            <th class="text-right font-medium px-4 py-3">Nota</th>
                            <th class="text-right font-medium px-4 py-3">Total Belanja</th>
                            <th class="text-right font-medium px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pelangganList as $p)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $p->nama }}</td>
                                <td class="px-4 py-3.5 text-xs font-medium text-slate-700">{{ $p->tipe }}</td>
                                <td class="px-4 py-3.5 font-mono text-slate-700">{{ $p->no_hp }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $p->alamat ?: '-' }}</td>
                                <td class="px-4 py-3.5 text-right font-mono tabular-nums text-slate-700">
                                    {{ (int) ($p->jumlah_transaksi ?? 0) }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono tabular-nums font-medium text-slate-900 whitespace-nowrap">
                                    {{ Format::rupiah($p->total_belanja ?? 0) }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @php
                                            $pelPayload = [
                                                'action' => route('pelanggan.update', $p),
                                                'nama' => $p->nama,
                                                'no_hp' => $p->no_hp,
                                                'tipe' => $p->tipe,
                                                'alamat' => $p->alamat ?? '',
                                            ];
                                        @endphp
                                        <button type="button" onclick='openEditPelModal(@json($pelPayload))'
                                                class="px-2.5 py-1.5 text-xs text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg">
                                            Ubah
                                        </button>
                                        @if ($isOwner)
                                            <form method="POST" action="{{ route('pelanggan.destroy', $p) }}"
                                                  onsubmit="return confirm('Hapus pelanggan {{ $p->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1.5 text-xs text-slate-500 hover:text-red-600 border border-slate-300 rounded-lg">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                    Tidak ada pelanggan ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Nama Supplier</th>
                            <th class="text-left font-medium px-4 py-3">Kontak Person</th>
                            <th class="text-left font-medium px-4 py-3">No. HP / Telepon</th>
                            <th class="text-left font-medium px-4 py-3">Alamat Gudang</th>
                            @if ($isOwner)
                                <th class="text-right font-medium px-5 py-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($supplierList as $s)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $s->nama }}</td>
                                <td class="px-4 py-3.5 text-slate-700">{{ $s->kontak_person ?: '-' }}</td>
                                <td class="px-4 py-3.5 font-mono text-slate-700">{{ $s->no_hp }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $s->alamat ?: '-' }}</td>
                                @if ($isOwner)
                                    <td class="px-5 py-3.5 text-right">
                                        @php
                                            $supPayload = [
                                                'action' => route('supplier.update', $s),
                                                'nama' => $s->nama,
                                                'kontak_person' => $s->kontak_person ?? '',
                                                'no_hp' => $s->no_hp,
                                                'alamat' => $s->alamat ?? '',
                                            ];
                                        @endphp
                                        <button type="button" onclick='openEditSupModal(@json($supPayload))'
                                                class="px-2.5 py-1.5 text-xs text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg">
                                            Ubah
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isOwner ? 5 : 4 }}" class="px-5 py-8 text-center text-slate-500">
                                    Tidak ada supplier ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Pelanggan Modal --}}
    <div id="pel-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
        <form id="pel-form" method="POST" action="{{ route('pelanggan.store') }}"
              class="bg-white border border-slate-200 rounded-xl w-full max-w-md p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="pel-method" value="POST">
            <div class="flex items-center justify-between">
                <h3 id="pel-title" class="font-display text-base font-bold text-slate-900">Tambah Pelanggan Baru</h3>
                <button type="button" onclick="closePelModal()" class="p-1 text-slate-500 hover:text-slate-900">×</button>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Tukang / Kontraktor</label>
                <input id="pel-nama" name="nama" type="text" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input id="pel-hp" name="no_hp" type="text" required class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                    <select id="pel-tipe" name="tipe" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="Tukang">Tukang</option>
                        <option value="Kontraktor">Kontraktor</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Alamat / Proyek</label>
                <input id="pel-alamat" name="alamat" type="text" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closePelModal()" class="px-4 py-2 text-sm text-slate-700 border border-slate-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>

    @if ($isOwner)
        {{-- Supplier Modal --}}
        <div id="sup-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
            <form id="sup-form" method="POST" action="{{ route('supplier.store') }}"
                  class="bg-white border border-slate-200 rounded-xl w-full max-w-md p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="sup-method" value="POST">
                <div class="flex items-center justify-between">
                    <h3 id="sup-title" class="font-display text-base font-bold text-slate-900">Tambah Supplier Baru</h3>
                    <button type="button" onclick="closeSupModal()" class="p-1 text-slate-500 hover:text-slate-900">×</button>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Perusahaan Supplier</label>
                    <input id="sup-nama" name="nama" type="text" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kontak Person</label>
                        <input id="sup-kontak" name="kontak_person" type="text" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">No. HP / Telepon</label>
                        <input id="sup-hp" name="no_hp" type="text" required class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Alamat</label>
                    <input id="sup-alamat" name="alamat" type="text" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeSupModal()" class="px-4 py-2 text-sm text-slate-700 border border-slate-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function openNewPelModal() {
        document.getElementById('pel-title').textContent = 'Tambah Pelanggan Baru';
        document.getElementById('pel-form').action = @json(route('pelanggan.store'));
        document.getElementById('pel-method').value = 'POST';
        document.getElementById('pel-nama').value = '';
        document.getElementById('pel-hp').value = '';
        document.getElementById('pel-tipe').value = 'Tukang';
        document.getElementById('pel-alamat').value = '';
        document.getElementById('pel-modal').classList.remove('hidden');
    }

    function openEditPelModal(d) {
        document.getElementById('pel-title').textContent = 'Ubah Data Pelanggan';
        document.getElementById('pel-form').action = d.action;
        document.getElementById('pel-method').value = 'PUT';
        document.getElementById('pel-nama').value = d.nama;
        document.getElementById('pel-hp').value = d.no_hp;
        document.getElementById('pel-tipe').value = d.tipe;
        document.getElementById('pel-alamat').value = d.alamat || '';
        document.getElementById('pel-modal').classList.remove('hidden');
    }

    function closePelModal() {
        document.getElementById('pel-modal').classList.add('hidden');
    }

    function openNewSupModal() {
        document.getElementById('sup-title').textContent = 'Tambah Supplier Baru';
        document.getElementById('sup-form').action = @json(route('supplier.store'));
        document.getElementById('sup-method').value = 'POST';
        document.getElementById('sup-nama').value = '';
        document.getElementById('sup-kontak').value = '';
        document.getElementById('sup-hp').value = '';
        document.getElementById('sup-alamat').value = '';
        document.getElementById('sup-modal').classList.remove('hidden');
    }

    function openEditSupModal(d) {
        document.getElementById('sup-title').textContent = 'Ubah Data Supplier';
        document.getElementById('sup-form').action = d.action;
        document.getElementById('sup-method').value = 'PUT';
        document.getElementById('sup-nama').value = d.nama;
        document.getElementById('sup-kontak').value = d.kontak_person || '';
        document.getElementById('sup-hp').value = d.no_hp;
        document.getElementById('sup-alamat').value = d.alamat || '';
        document.getElementById('sup-modal').classList.remove('hidden');
    }

    function closeSupModal() {
        document.getElementById('sup-modal').classList.add('hidden');
    }
</script>
@endpush
