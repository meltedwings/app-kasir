@extends('layouts.app')

@section('title', 'Stok Barang & Kategori — TB. Karya Mandiri')

@section('content')
@php
    use App\Support\Format;
    $satuanOptions = ['sak', 'kaleng', 'batang', 'lembar', 'dus', 'meter', 'pcs', 'kg', 'rol'];
@endphp

<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-slate-900">Stok Barang &amp; Kategori</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                @if ($isOwner)
                    Kelola master barang, harga jual, harga beli/modal, dan jenis kategori material.
                @else
                    Lihat daftar stok material, harga jual, dan riwayat keluar-masuk barang.
                @endif
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <div class="flex items-center p-1 bg-slate-200/70 rounded-lg">
                <a href="{{ route('stok.index', ['tab' => 'barang']) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap {{ $tab === 'barang' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                    Master Barang
                </a>
                <a href="{{ route('stok.index', ['tab' => 'kategori']) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap {{ $tab === 'kategori' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                    Kategori ({{ $kategoriList->count() }})
                </a>
            </div>

            @if ($isOwner && $tab === 'barang')
                <button type="button" onclick="openNewBarangModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg whitespace-nowrap">
                    <span>+ Tambah Barang</span>
                </button>
            @endif
            @if ($isOwner && $tab === 'kategori')
                <button type="button" onclick="openNewKategoriModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg whitespace-nowrap">
                    <span>+ Tambah Kategori</span>
                </button>
            @endif
        </div>
    </div>

    @if ($tab === 'barang')
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <form method="GET" action="{{ route('stok.index') }}"
                  class="p-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <input type="hidden" name="tab" value="barang">
                <div class="relative flex-1 max-w-md flex gap-2">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari kode SKU atau nama barang..."
                               class="w-full pl-10 pr-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                    </div>
                    <button type="submit" class="px-3.5 py-2 text-xs font-semibold bg-slate-900 text-white rounded-lg hover:bg-slate-800">
                        Cari
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <select name="kategori_id" onchange="this.form.submit()"
                            class="px-3 py-2 text-xs font-medium border border-slate-300 rounded-lg bg-white text-slate-700">
                        <option value="all">Semua Kategori</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k->id }}" @selected((string) $kategoriFilter === (string) $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>

                    <label class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border cursor-pointer transition-colors whitespace-nowrap {{ $onlyLowStock ? 'bg-amber-50 border-amber-400 text-amber-800' : 'bg-white border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                        <input type="checkbox" name="low_stock" value="1" @checked($onlyLowStock) onchange="this.form.submit()" class="hidden">
                        <span>Stok Menipis Saja</span>
                    </label>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Kode &amp; Nama Barang</th>
                            <th class="text-left font-medium px-4 py-3">Kategori</th>
                            <th class="text-left font-medium px-4 py-3">Satuan</th>
                            @if ($isOwner)
                                <th class="text-right font-medium px-4 py-3">Harga Beli</th>
                            @endif
                            <th class="text-right font-medium px-4 py-3">Harga Jual</th>
                            @if ($isOwner)
                                <th class="text-right font-medium px-4 py-3">Margin/Unit</th>
                            @endif
                            <th class="text-right font-medium px-4 py-3">Stok</th>
                            <th class="text-right font-medium px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($barangList as $b)
                            @php
                                $isLow = $b->stok <= $b->stok_min;
                                $margin = $isOwner ? ($b->harga_jual - $b->harga_beli) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-900">{{ $b->nama }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ $b->kode_sku }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $b->kategori?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $b->satuan }}</td>
                                @if ($isOwner)
                                    <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-600 whitespace-nowrap">
                                        {{ Format::rupiah($b->harga_beli) }}
                                    </td>
                                @endif
                                <td class="px-4 py-3 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                                    {{ Format::rupiah($b->harga_jual) }}
                                </td>
                                @if ($isOwner)
                                    <td class="px-4 py-3 text-right font-mono tabular-nums text-emerald-700 whitespace-nowrap">
                                        {{ Format::rupiah($margin) }}
                                    </td>
                                @endif
                                <td class="px-4 py-3 text-right font-mono tabular-nums whitespace-nowrap">
                                    <span class="{{ $isLow ? 'font-bold text-amber-700' : 'font-semibold text-slate-900' }}">{{ $b->stok }}</span>
                                    <span class="text-xs text-slate-400 ml-1">/ min {{ $b->stok_min }}</span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="openKartuStok('{{ route('barang.kartu-stok', $b) }}')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg whitespace-nowrap">
                                            <span>Kartu Stok</span>
                                        </button>
                                        @if ($isOwner)
                                            @php
                                                $editPayload = [
                                                    'action' => route('barang.update', $b),
                                                    'kode_sku' => $b->kode_sku,
                                                    'nama' => $b->nama,
                                                    'kategori_id' => $b->kategori_id,
                                                    'satuan' => $b->satuan,
                                                    'harga_jual' => $b->harga_jual,
                                                    'harga_beli' => $b->harga_beli,
                                                    'stok_min' => $b->stok_min,
                                                ];
                                            @endphp
                                            <button type="button" onclick='openEditBarangModal(@json($editPayload))'
                                                    aria-label="Ubah {{ $b->nama }}"
                                                    class="px-2 py-1.5 text-xs text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg hover:bg-slate-50">
                                                Ubah
                                            </button>
                                            <form method="POST" action="{{ route('barang.destroy', $b) }}"
                                                  onsubmit="return confirm('Hapus barang {{ $b->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2 py-1.5 text-xs text-slate-500 hover:text-red-600 border border-slate-300 rounded-lg hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isOwner ? 8 : 6 }}" class="px-5 py-8 text-center text-slate-500">
                                    Tidak ada barang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                        <th class="text-left font-medium px-5 py-3">Nama Kategori</th>
                        <th class="text-left font-medium px-4 py-3">Deskripsi</th>
                        <th class="text-right font-medium px-4 py-3">Jumlah Barang</th>
                        @if ($isOwner)
                            <th class="text-right font-medium px-5 py-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($kategoriList as $k)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $k->nama }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $k->deskripsi ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-right font-mono tabular-nums text-slate-700">
                                {{ $k->barang_count }} SKU
                            </td>
                            @if ($isOwner)
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @php
                                            $katPayload = [
                                                'action' => route('kategori.update', $k),
                                                'nama' => $k->nama,
                                                'deskripsi' => $k->deskripsi ?? '',
                                            ];
                                        @endphp
                                        <button type="button" onclick='openEditKategoriModal(@json($katPayload))'
                                                class="px-2.5 py-1.5 text-xs text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('kategori.destroy', $k) }}"
                                              onsubmit="return confirm('Hapus kategori {{ $k->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-xs text-slate-500 hover:text-red-600 border border-slate-300 rounded-lg">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($isOwner)
        {{-- Owner Barang Modal --}}
        <div id="barang-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
            <form id="barang-form" method="POST" action="{{ route('barang.store') }}"
                  class="bg-white border border-slate-200 rounded-xl w-full max-w-lg p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="bm-method" value="POST">
                <div class="flex items-center justify-between">
                    <h3 id="bm-title" class="font-display text-base font-bold text-slate-900">Tambah Barang Baru</h3>
                    <button type="button" onclick="closeBarangModal()" class="p-1 text-slate-500 hover:text-slate-900">×</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kode SKU</label>
                        <input id="bm-sku" name="kode_sku" type="text" required placeholder="SMN-003"
                               class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                        <select id="bm-kategori" name="kategori_id" required
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Barang</label>
                    <input id="bm-nama" name="nama" type="text" required placeholder="Misal: Semen Gresik 50kg"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Satuan</label>
                        <select id="bm-satuan" name="satuan" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                            @foreach ($satuanOptions as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Harga Beli (Modal)</label>
                        <input id="bm-hb" name="harga_beli" type="number" min="0" required
                               class="w-full px-3 py-2 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Harga Jual</label>
                        <input id="bm-hj" name="harga_jual" type="number" min="0" required
                               class="w-full px-3 py-2 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div id="bm-stok-wrap">
                        <label class="block text-xs font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input id="bm-stok" name="stok" type="number" min="0" value="0"
                               class="w-full px-3 py-2 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Batas Stok Minimum</label>
                        <input id="bm-stok-min" name="stok_min" type="number" min="0" value="5" required
                               class="w-full px-3 py-2 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeBarangModal()"
                            class="px-4 py-2 text-sm text-slate-700 border border-slate-300 rounded-lg hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>

        {{-- Owner Kategori Modal --}}
        <div id="kategori-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
            <form id="kategori-form" method="POST" action="{{ route('kategori.store') }}"
                  class="bg-white border border-slate-200 rounded-xl w-full max-w-md p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="km-method" value="POST">
                <h3 id="km-title" class="font-display text-base font-bold text-slate-900">Tambah Kategori Baru</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Kategori</label>
                    <input id="km-nama" name="nama" type="text" required placeholder="Misal: Atap & Seng"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                    <input id="km-desc" name="deskripsi" type="text" placeholder="Keterangan singkat jenis barang"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeKategoriModal()"
                            class="px-4 py-2 text-sm text-slate-700 border border-slate-300 rounded-lg">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Kartu Stok Modal --}}
    <div id="kartu-stok-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 id="ks-title" class="font-display text-base font-bold text-slate-900">Kartu Stok</h3>
                    <p id="ks-subtitle" class="text-xs text-slate-500 font-mono"></p>
                </div>
                <button type="button" onclick="closeKartuStok()"
                        class="p-1.5 text-slate-500 hover:text-slate-900 rounded-lg hover:bg-slate-100">×</button>
            </div>
            <div class="overflow-y-auto flex-1">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500">
                            <th class="text-left font-medium px-5 py-2.5">Waktu</th>
                            <th class="text-left font-medium px-3 py-2.5">Jenis</th>
                            <th class="text-right font-medium px-3 py-2.5">Perubahan</th>
                            <th class="text-right font-medium px-3 py-2.5">Stok Akhir</th>
                            <th class="text-left font-medium px-5 py-2.5">Keterangan &amp; Operator</th>
                        </tr>
                    </thead>
                    <tbody id="ks-rows" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function escStok(v) {
        return String(v ?? '').replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
    }

    function openNewBarangModal() {
        document.getElementById('bm-title').textContent = 'Tambah Barang Baru';
        document.getElementById('barang-form').action = @json(route('barang.store'));
        document.getElementById('bm-method').value = 'POST';
        document.getElementById('bm-sku').value = '';
        document.getElementById('bm-nama').value = '';
        document.getElementById('bm-hb').value = '';
        document.getElementById('bm-hj').value = '';
        document.getElementById('bm-stok').value = '0';
        document.getElementById('bm-stok-min').value = '5';
        document.getElementById('bm-stok-wrap').classList.remove('hidden');
        document.getElementById('barang-modal').classList.remove('hidden');
    }

    function openEditBarangModal(data) {
        document.getElementById('bm-title').textContent = 'Ubah Master Barang';
        document.getElementById('barang-form').action = data.action;
        document.getElementById('bm-method').value = 'PUT';
        document.getElementById('bm-sku').value = data.kode_sku;
        document.getElementById('bm-nama').value = data.nama;
        document.getElementById('bm-kategori').value = data.kategori_id;
        document.getElementById('bm-satuan').value = data.satuan;
        document.getElementById('bm-hb').value = data.harga_beli;
        document.getElementById('bm-hj').value = data.harga_jual;
        document.getElementById('bm-stok-min').value = data.stok_min;
        document.getElementById('bm-stok-wrap').classList.add('hidden');
        document.getElementById('barang-modal').classList.remove('hidden');
    }

    function closeBarangModal() {
        document.getElementById('barang-modal').classList.add('hidden');
    }

    function openNewKategoriModal() {
        document.getElementById('km-title').textContent = 'Tambah Kategori Baru';
        document.getElementById('kategori-form').action = @json(route('kategori.store'));
        document.getElementById('km-method').value = 'POST';
        document.getElementById('km-nama').value = '';
        document.getElementById('km-desc').value = '';
        document.getElementById('kategori-modal').classList.remove('hidden');
    }

    function openEditKategoriModal(data) {
        document.getElementById('km-title').textContent = 'Ubah Kategori';
        document.getElementById('kategori-form').action = data.action;
        document.getElementById('km-method').value = 'PUT';
        document.getElementById('km-nama').value = data.nama;
        document.getElementById('km-desc').value = data.deskripsi || '';
        document.getElementById('kategori-modal').classList.remove('hidden');
    }

    function closeKategoriModal() {
        document.getElementById('kategori-modal').classList.add('hidden');
    }

    async function openKartuStok(url) {
        const modal = document.getElementById('kartu-stok-modal');
        const tbody = document.getElementById('ks-rows');
        tbody.innerHTML = '<tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Memuat riwayat mutasi stok...</td></tr>';
        modal.classList.remove('hidden');

        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const json = await res.json();
        const b = json.barang;

        document.getElementById('ks-title').textContent = `Kartu Stok: ${b.nama}`;
        document.getElementById('ks-subtitle').textContent = `${b.kode_sku} · Stok saat ini: ${b.stok} ${b.satuan}`;

        if (!json.data || json.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada mutasi stok tercatat.</td></tr>';
            return;
        }

        tbody.innerHTML = json.data.map((row) => {
            const tgl = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
            }).format(new Date(row.created_at));
            const color = row.tipe === 'MASUK' ? 'text-emerald-700' : 'text-amber-700';
            const qty = row.qty_perubahan > 0 ? `+${row.qty_perubahan}` : row.qty_perubahan;
            return `
                <tr>
                    <td class="px-5 py-2.5 text-slate-600 whitespace-nowrap">${tgl}</td>
                    <td class="px-3 py-2.5 font-semibold"><span class="${color}">${escStok(row.tipe)}</span></td>
                    <td class="px-3 py-2.5 text-right font-mono tabular-nums font-semibold">${qty}</td>
                    <td class="px-3 py-2.5 text-right font-mono tabular-nums text-slate-900">${row.stok_sesudah} ${escStok(b.satuan)}</td>
                    <td class="px-5 py-2.5 text-slate-600">${escStok(row.keterangan)} · ${escStok(row.user_nama)}</td>
                </tr>
            `;
        }).join('');
    }

    function closeKartuStok() {
        document.getElementById('kartu-stok-modal').classList.add('hidden');
    }
</script>
@endpush
