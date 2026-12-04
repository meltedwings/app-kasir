@extends('layouts.app')

@section('title', 'Barang Masuk — TB. Karya Mandiri')

@section('content')
@php
    use App\Support\Format;
    $barangPayload = $barangList->map(function ($b) use ($isOwner) {
        $item = [
            'id' => $b->id,
            'kode_sku' => $b->kode_sku,
            'nama' => $b->nama,
            'satuan' => $b->satuan,
            'stok' => $b->stok,
        ];
        if ($isOwner) {
            $item['harga_beli'] = $b->harga_beli;
        }
        return $item;
    })->values();
@endphp

<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl font-bold text-slate-900">
            Pembelian &amp; Barang Masuk Supplier
        </h2>
        <p class="text-sm text-slate-500 mt-0.5">
            @if ($isOwner)
                Catat pengiriman barang dari supplier beserta harga beli/modal. Stok otomatis bertambah.
            @else
                Catat jumlah barang masuk dari supplier. Stok gudang otomatis bertambah (tanpa akses harga beli).
            @endif
        </p>
    </div>

    {{-- Input Barang Masuk Form --}}
    <form method="POST" action="{{ route('pembelian.store') }}" id="pembelian-form"
          class="bg-white border border-slate-200 rounded-xl p-5 space-y-5">
        @csrf
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16h6"/><path d="M19 13v6"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg>
                <h3 class="font-display text-base font-semibold text-slate-900">
                    Form Input Barang Masuk
                </h3>
            </div>
            <button type="button" onclick="addDraftLine()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg whitespace-nowrap self-start sm:self-auto">
                <span>+ Tambah Baris Barang</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="pb-supplier" class="block text-xs font-medium text-slate-700 mb-1.5">Supplier</label>
                <select id="pb-supplier" name="supplier_id" required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach ($supplierList as $s)
                        <option value="{{ $s->id }}" @selected((string) old('supplier_id', $supplierList->first()?->id) === (string) $s->id)>
                            {{ $s->nama }} ({{ $s->kontak_person ?: $s->no_hp }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pb-catatan" class="block text-xs font-medium text-slate-700 mb-1.5">
                    Catatan / No. Surat Jalan Supplier
                </label>
                <input id="pb-catatan" type="text" name="catatan" value="{{ old('catatan') }}"
                       placeholder="Misal: SJ-0092 dikirim truk pagi"
                       class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
        </div>

        <div id="pb-empty-box" class="p-6 border border-dashed border-slate-300 rounded-lg text-center text-sm text-slate-500">
            Klik &ldquo;+ Tambah Baris Barang&rdquo; untuk memasukkan item yang datang dari supplier.
        </div>

        <div id="pb-table-wrap" class="hidden overflow-x-auto border border-slate-200 rounded-lg">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500">
                        <th class="text-left font-medium px-4 py-2.5">Material</th>
                        <th class="text-right font-medium px-3 py-2.5">Stok Sekarang</th>
                        <th class="text-right font-medium px-3 py-2.5">Qty Masuk</th>
                        @if ($isOwner)
                            <th class="text-right font-medium px-3 py-2.5">Harga Beli Satuan (Rp)</th>
                            <th class="text-right font-medium px-3 py-2.5">Subtotal</th>
                        @endif
                        <th class="text-right font-medium px-4 py-2.5">Hapus</th>
                    </tr>
                </thead>
                <tbody id="pb-lines-body" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
            <div>
                @if ($isOwner)
                    <div id="pb-owner-summary" class="hidden space-y-1.5">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="update_harga_beli" value="1" checked
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span>Perbarui harga beli master barang sesuai faktur ini</span>
                        </label>
                        <div class="text-sm font-semibold text-slate-900">
                            Total Pembelian: <span id="pb-total-draft" class="font-mono tabular-nums">Rp 0</span>
                        </div>
                    </div>
                @endif
            </div>
            <button type="submit" id="pb-submit-btn" disabled
                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 disabled:bg-slate-200 disabled:text-slate-400 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                Simpan Barang Masuk
            </button>
        </div>
    </form>

    {{-- History Table --}}
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="font-display text-base font-semibold text-slate-900">Riwayat Barang Masuk</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                        <th class="text-left font-medium px-5 py-3">No. Faktur &amp; Tanggal</th>
                        <th class="text-left font-medium px-4 py-3">Supplier</th>
                        <th class="text-left font-medium px-4 py-3">Penerima</th>
                        <th class="text-right font-medium px-4 py-3">Total Qty</th>
                        @if ($isOwner)
                            <th class="text-right font-medium px-4 py-3">Total Pembelian</th>
                        @endif
                        <th class="text-right font-medium px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($riwayat as $pb)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3">
                                <div class="font-mono font-semibold text-slate-900">{{ $pb->no_faktur }}</div>
                                <div class="text-xs text-slate-500">{{ Format::tanggal($pb->tanggal) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $pb->supplier?->nama ?? '-' }}</div>
                                @if ($pb->catatan)
                                    <div class="text-xs text-slate-500">{{ $pb->catatan }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $pb->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-700">
                                {{ (int) ($pb->total_qty ?? 0) }} ({{ (int) ($pb->jumlah_jenis ?? 0) }} jenis)
                            </td>
                            @if ($isOwner)
                                <td class="px-4 py-3 text-right font-mono tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                                    {{ Format::rupiah($pb->total_beli) }}
                                </td>
                            @endif
                            <td class="px-5 py-3 text-right">
                                <button type="button" onclick="openPembelianDetail('{{ route('pembelian.show', $pb) }}')"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isOwner ? 6 : 5 }}" class="px-5 py-8 text-center text-slate-500">
                                Belum ada catatan barang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Modal --}}
    <div id="pb-detail-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-xl w-full max-w-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">Detail Barang Masuk</h3>
                    <p id="pb-modal-subtitle" class="text-xs text-slate-500 font-mono"></p>
                </div>
                <button type="button" onclick="closePembelianDetail()"
                        class="p-1.5 text-slate-500 hover:text-slate-900 rounded-lg hover:bg-slate-100">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div id="pb-modal-body" class="p-6 space-y-4"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pbIsOwner = @json($isOwner);
    const pbBarangList = @json($barangPayload);
    let pbLines = [];

    function esc(v) {
        return String(v ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;');
    }

    function addDraftLine() {
        if (pbBarangList.length === 0) return;
        const first = pbBarangList[0];
        pbLines.push({
            barang_id: first.id,
            qty: 1,
            harga_beli_satuan: pbIsOwner ? (first.harga_beli ?? 0) : 0,
        });
        renderLines();
    }

    function updateLineBarang(idx, barangId) {
        const bid = Number(barangId);
        pbLines[idx].barang_id = bid;
        if (pbIsOwner) {
            const found = pbBarangList.find((b) => b.id === bid);
            if (found && found.harga_beli !== undefined) {
                pbLines[idx].harga_beli_satuan = found.harga_beli;
            }
        }
        renderLines();
    }

    function updateLineQty(idx, val) {
        pbLines[idx].qty = Math.max(1, Number(val || 1));
        renderTotalsOnly();
    }

    function updateLineCost(idx, val) {
        pbLines[idx].harga_beli_satuan = Math.max(0, Number(val || 0));
        renderTotalsOnly();
    }

    function removeLine(idx) {
        pbLines.splice(idx, 1);
        renderLines();
    }

    function renderTotalsOnly() {
        if (!pbIsOwner) return;
        let total = 0;
        pbLines.forEach((line, idx) => {
            const sub = line.qty * (line.harga_beli_satuan || 0);
            total += sub;
            const subEl = document.getElementById(`pb-sub-${idx}`);
            if (subEl) subEl.textContent = window.formatRupiah(sub);
        });
        const totalEl = document.getElementById('pb-total-draft');
        if (totalEl) totalEl.textContent = window.formatRupiah(total);
    }

    function renderLines() {
        const hasLines = pbLines.length > 0;
        document.getElementById('pb-empty-box').classList.toggle('hidden', hasLines);
        document.getElementById('pb-table-wrap').classList.toggle('hidden', !hasLines);
        document.getElementById('pb-submit-btn').disabled = !hasLines;
        const ownerSummary = document.getElementById('pb-owner-summary');
        if (ownerSummary) ownerSummary.classList.toggle('hidden', !hasLines);

        const body = document.getElementById('pb-lines-body');
        body.innerHTML = pbLines.map((line, idx) => {
            const selected = pbBarangList.find((b) => b.id === line.barang_id);
            const optionsHtml = pbBarangList.map((b) =>
                `<option value="${b.id}" ${b.id === line.barang_id ? 'selected' : ''}>[${esc(b.kode_sku)}] ${esc(b.nama)} (${esc(b.satuan)})</option>`
            ).join('');

            const ownerCols = pbIsOwner ? `
                <td class="px-3 py-2.5 text-right">
                    <input type="number" min="0" required name="items[${idx}][harga_beli_satuan]"
                           value="${line.harga_beli_satuan}" oninput="updateLineCost(${idx}, this.value)"
                           class="w-36 text-right px-2.5 py-1.5 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                </td>
                <td id="pb-sub-${idx}" class="px-3 py-2.5 text-right font-mono tabular-nums font-medium text-slate-900 whitespace-nowrap">
                    ${window.formatRupiah(line.qty * (line.harga_beli_satuan || 0))}
                </td>` : '';

            return `
                <tr>
                    <td class="px-4 py-2.5">
                        <select name="items[${idx}][barang_id]" onchange="updateLineBarang(${idx}, this.value)"
                                class="w-full min-w-[220px] px-2.5 py-1.5 text-sm border border-slate-300 rounded-lg bg-white">
                            ${optionsHtml}
                        </select>
                    </td>
                    <td class="px-3 py-2.5 text-right font-mono tabular-nums text-xs text-slate-500 whitespace-nowrap">
                        ${selected ? `${selected.stok} ${esc(selected.satuan)}` : '-'}
                    </td>
                    <td class="px-3 py-2.5 text-right">
                        <input type="number" min="1" required name="items[${idx}][qty]"
                               value="${line.qty}" oninput="updateLineQty(${idx}, this.value)"
                               class="w-24 text-right px-2.5 py-1.5 text-sm font-mono tabular-nums border border-slate-300 rounded-lg">
                    </td>
                    ${ownerCols}
                    <td class="px-4 py-2.5 text-right">
                        <button type="button" onclick="removeLine(${idx})" class="p-1.5 text-slate-400 hover:text-red-600" aria-label="Hapus baris">×</button>
                    </td>
                </tr>
            `;
        }).join('');

        renderTotalsOnly();
    }

    async function openPembelianDetail(url) {
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const { data } = await res.json();

        document.getElementById('pb-modal-subtitle').textContent = `${data.no_faktur} · ${data.supplier_nama}`;
        const tgl = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
        }).format(new Date(data.tanggal));

        const rowsHtml = data.items.map((it) => `
            <tr>
                <td class="px-3 py-2">
                    <div class="font-medium text-slate-900">${esc(it.barang_nama)}</div>
                    <div class="text-xs text-slate-500 font-mono">${esc(it.kode_sku)}</div>
                </td>
                <td class="px-3 py-2 text-right font-mono tabular-nums">+${it.qty} ${esc(it.satuan)}</td>
                ${pbIsOwner ? `<td class="px-3 py-2 text-right font-mono tabular-nums">${window.formatRupiah(it.harga_beli_satuan)}</td>
                               <td class="px-3 py-2 text-right font-mono tabular-nums font-medium">${window.formatRupiah(it.subtotal_beli)}</td>` : ''}
            </tr>
        `).join('');

        const totalHtml = pbIsOwner && typeof data.total_beli === 'number'
            ? `<div class="flex justify-between items-center pt-2 border-t border-slate-200 font-semibold text-sm">
                    <span>Total Nilai Pembelian</span>
                    <span class="font-mono tabular-nums">${window.formatRupiah(data.total_beli)}</span>
               </div>`
            : '';

        document.getElementById('pb-modal-body').innerHTML = `
            <div class="text-xs text-slate-600 flex flex-wrap gap-x-4 gap-y-1">
                <span>Tanggal: ${tgl}</span>
                <span>Penerima: ${esc(data.user_nama)}</span>
            </div>
            <table class="w-full text-sm border border-slate-200 rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500">
                        <th class="text-left font-medium px-3 py-2">Barang</th>
                        <th class="text-right font-medium px-3 py-2">Qty Masuk</th>
                        ${pbIsOwner ? '<th class="text-right font-medium px-3 py-2">Harga Beli</th><th class="text-right font-medium px-3 py-2">Subtotal</th>' : ''}
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">${rowsHtml}</tbody>
            </table>
            ${totalHtml}
        `;
        document.getElementById('pb-detail-modal').classList.remove('hidden');
    }

    function closePembelianDetail() {
        document.getElementById('pb-detail-modal').classList.add('hidden');
    }
</script>
@endpush
