@extends('layouts.app')

@section('title', 'Kasir Penjualan — TB. Karya Mandiri')

@section('content')
<div class="space-y-5">
    <div class="no-print">
        <h2 class="font-display text-xl font-bold text-slate-900">Kasir Penjualan</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            Pilih material dari katalog untuk membuat nota jual. Stok berkurang otomatis saat nota disimpan.
        </p>
    </div>

    <div class="no-print grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left: Catalog --}}
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="p-4 border-b border-slate-200 space-y-3">
                <div class="relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="pos-search"
                           type="text"
                           placeholder="Cari nama barang, kode SKU, atau kategori..."
                           class="w-full pl-10 pr-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-1" id="pos-category-pills">
                    <button type="button" data-kat="all"
                            class="pos-kat-btn px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap shrink-0 bg-slate-900 text-white">
                        Semua Kategori
                    </button>
                    @foreach ($kategoriList as $kat)
                        <button type="button" data-kat="{{ $kat->id }}"
                                class="pos-kat-btn px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap shrink-0 bg-slate-100 text-slate-600 hover:bg-slate-200">
                            {{ $kat->nama }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="pos-catalog-list" class="divide-y divide-slate-100 max-h-[580px] overflow-y-auto"></div>
        </div>

        {{-- Right: Nota Cart --}}
        <form id="pos-checkout-form" class="lg:col-span-5 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    <h3 class="font-display text-base font-semibold text-slate-900">Keranjang Nota</h3>
                </div>
                <span id="pos-total-units" class="text-xs font-mono text-slate-500 tabular-nums">0 unit</span>
            </div>

            <div class="p-5 space-y-4">
                {{-- Customer Selection --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="pos-pelanggan" class="text-xs font-medium text-slate-700">
                            Pelanggan (Tukang / Kontraktor)
                        </label>
                        <button type="button" onclick="openQuickPelangganModal()"
                                class="inline-flex items-center gap-1 text-xs font-medium text-amber-700 hover:text-amber-800">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                            <span>Pelanggan Baru</span>
                        </button>
                    </div>
                    <select id="pos-pelanggan" class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <option value="">Pembeli Umum (Walk-in)</option>
                        @foreach ($pelangganList as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->tipe }}) — {{ $p->no_hp }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Cart Items --}}
                <div id="pos-cart-container" class="border border-slate-200 rounded-lg divide-y divide-slate-100 max-h-64 overflow-y-auto">
                    <div class="p-6 text-center text-xs text-slate-500">
                        Belum ada barang di nota. Klik &ldquo;+ Tambah&rdquo; dari daftar material.
                    </div>
                </div>

                {{-- Payment Method --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Metode Pembayaran</label>
                    <div class="grid grid-cols-4 gap-1.5" id="pos-metode-buttons">
                        @foreach (['Tunai', 'Transfer', 'QRIS', 'Tempo'] as $m)
                            <button type="button" data-metode="{{ $m }}"
                                    class="pos-metode-btn py-2 text-xs font-medium rounded-lg border transition-colors {{ $m === 'Tunai' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                                {{ $m }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div id="pos-tunai-box">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="pos-bayar" class="text-xs font-medium text-slate-700">Uang Diterima (Rp)</label>
                        <button type="button" id="pos-uang-pas-btn" onclick="setUangPas()"
                                class="hidden text-xs font-medium text-amber-700 hover:text-amber-800">
                            Uang Pas
                        </button>
                    </div>
                    <input id="pos-bayar" type="number" min="0" placeholder="0"
                           class="w-full px-3 py-2 text-sm font-mono tabular-nums border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label for="pos-catatan" class="block text-xs font-medium text-slate-700 mb-1.5">Catatan Nota (Opsional)</label>
                    <input id="pos-catatan" type="text" placeholder="Misal: Kirim ke proyek Jl. Merdeka"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="pt-3 border-t border-slate-200 space-y-2">
                    <div class="flex items-center justify-between text-base font-bold text-slate-900">
                        <span>Total Nota</span>
                        <span id="pos-total-nota" class="font-mono tabular-nums">Rp 0</span>
                    </div>
                    <div id="pos-kembalian-row" class="flex items-center justify-between text-xs text-slate-600">
                        <span>Kembalian</span>
                        <span id="pos-kembalian" class="font-mono tabular-nums font-semibold">Rp 0</span>
                    </div>
                </div>

                <div id="pos-error" class="hidden p-3 bg-red-50 border border-red-200 rounded-lg text-xs text-red-700"></div>

                <button type="submit" id="pos-submit-btn" disabled
                        class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 disabled:bg-slate-200 disabled:text-slate-400 text-white text-sm font-semibold rounded-lg transition-colors">
                    Simpan &amp; Cetak Nota
                </button>
            </div>
        </form>
    </div>

    {{-- Quick Add Customer Modal --}}
    <div id="quick-pelanggan-modal" class="no-print hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
        <form id="quick-pelanggan-form" class="bg-white border border-slate-200 rounded-xl w-full max-w-md p-6 space-y-4">
            <h3 class="font-display text-base font-bold text-slate-900">Tambah Pelanggan Baru</h3>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Tukang / Kontraktor</label>
                <input id="qp-nama" type="text" required placeholder="Misal: Pak Joko"
                       class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input id="qp-hp" type="text" required placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kategori Pelanggan</label>
                <select id="qp-tipe" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                    <option value="Tukang">Tukang</option>
                    <option value="Kontraktor">Kontraktor</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeQuickPelangganModal()"
                        class="px-4 py-2 text-sm text-slate-700 border border-slate-300 rounded-lg hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="qp-submit-btn"
                        class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 rounded-lg hover:bg-slate-800">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    {{-- Receipt Modal --}}
    <div id="receipt-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
            <div class="no-print flex items-center justify-between px-6 py-4 border-b border-slate-200">
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">Nota Penjualan</h3>
                    <p id="rcp-no-nota-top" class="text-xs text-slate-500 font-mono"></p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-colors whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
                        <span>Cetak Nota</span>
                    </button>
                    <button type="button" onclick="closeReceiptModal()"
                            class="p-1.5 text-slate-500 hover:text-slate-900 rounded-lg hover:bg-slate-100">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            </div>
            <div id="receipt-body" class="p-6 overflow-y-auto text-sm space-y-5"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const isOwner = @json($isOwner);
    let barangList = @json($barangList);
    let selectedKat = 'all';
    let searchQuery = '';
    let cart = [];
    let metodeBayar = 'Tunai';

    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function renderCatalog() {
        const q = searchQuery.trim().toLowerCase();
        const filtered = barangList.filter((item) => {
            if (selectedKat !== 'all' && String(item.kategori_id) !== String(selectedKat)) return false;
            if (!q) return true;
            return item.nama.toLowerCase().includes(q)
                || item.kode_sku.toLowerCase().includes(q)
                || item.kategori_nama.toLowerCase().includes(q);
        });

        const container = document.getElementById('pos-catalog-list');
        if (filtered.length === 0) {
            container.innerHTML = '<div class="p-8 text-sm text-slate-500 text-center">Tidak ada barang yang cocok dengan pencarian.</div>';
            return;
        }

        container.innerHTML = filtered.map((b) => {
            const inCart = cart.find((c) => c.barang.id === b.id);
            const outOfStock = b.stok <= 0;
            const lowStock = b.stok > 0 && b.stok <= b.stok_min;
            const stockClass = outOfStock ? 'text-red-600' : (lowStock ? 'text-amber-700' : 'text-emerald-700');
            const stockText = outOfStock ? 'Habis' : `Stok ${b.stok} ${escapeHtml(b.satuan)}`;
            const disabled = outOfStock || (inCart && inCart.qty >= b.stok);
            const btnLabel = inCart ? `Tambah (${inCart.qty})` : '+ Tambah';

            return `
                <div class="px-4 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50/80 transition-colors">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-900 truncate">${escapeHtml(b.nama)}</div>
                        <div class="text-xs text-slate-500 mt-0.5 flex flex-wrap items-center gap-x-1.5">
                            <span class="font-mono">${escapeHtml(b.kode_sku)}</span>
                            <span aria-hidden="true">·</span>
                            <span>${escapeHtml(b.kategori_nama)}</span>
                            <span aria-hidden="true">·</span>
                            <span class="font-mono tabular-nums font-medium ${stockClass}">${stockText}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="text-right">
                            <div class="font-mono text-sm font-bold text-slate-900 tabular-nums">${window.formatRupiah(b.harga_jual)}</div>
                            <div class="text-[11px] text-slate-500">per ${escapeHtml(b.satuan)}</div>
                        </div>
                        <button type="button" ${disabled ? 'disabled' : ''} onclick="addToCart(${b.id})"
                                class="px-3 py-2 text-xs font-semibold rounded-lg bg-slate-900 hover:bg-slate-800 disabled:bg-slate-200 disabled:text-slate-400 text-white transition-colors whitespace-nowrap shrink-0">
                            ${btnLabel}
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderCart() {
        const container = document.getElementById('pos-cart-container');
        const totalUnits = cart.reduce((s, i) => s + i.qty, 0);
        const totalBelanja = cart.reduce((s, i) => s + i.barang.harga_jual * i.qty, 0);

        document.getElementById('pos-total-units').textContent = `${totalUnits} unit`;
        document.getElementById('pos-total-nota').textContent = window.formatRupiah(totalBelanja);
        document.getElementById('pos-submit-btn').disabled = cart.length === 0;
        document.getElementById('pos-uang-pas-btn').classList.toggle('hidden', totalBelanja <= 0);

        const bayarInput = document.getElementById('pos-bayar');
        const bayarVal = metodeBayar === 'Tunai' ? Number(bayarInput.value || 0) : totalBelanja;
        const kembalian = Math.max(0, bayarVal - totalBelanja);
        document.getElementById('pos-kembalian').textContent = window.formatRupiah(kembalian);

        if (cart.length === 0) {
            container.innerHTML = '<div class="p-6 text-center text-xs text-slate-500">Belum ada barang di nota. Klik &ldquo;+ Tambah&rdquo; dari daftar material.</div>';
            return;
        }

        container.innerHTML = cart.map((item) => `
            <div class="p-3 flex items-center justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-medium text-slate-900 truncate">${escapeHtml(item.barang.nama)}</div>
                    <div class="text-xs text-slate-500 font-mono tabular-nums">
                        ${window.formatRupiah(item.barang.harga_jual)} / ${escapeHtml(item.barang.satuan)}
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" onclick="updateQty(${item.barang.id}, -1)"
                            class="w-7 h-7 flex items-center justify-center border border-slate-300 rounded-md hover:bg-slate-100 text-slate-700">-</button>
                    <input type="number" min="1" max="${item.barang.stok}" value="${item.qty}"
                           onchange="setExactQty(${item.barang.id}, this.value)"
                           class="w-12 text-center py-1 text-xs font-mono tabular-nums border border-slate-300 rounded-md">
                    <button type="button" onclick="updateQty(${item.barang.id}, 1)"
                            class="w-7 h-7 flex items-center justify-center border border-slate-300 rounded-md hover:bg-slate-100 text-slate-700">+</button>
                    <button type="button" onclick="removeFromCart(${item.barang.id})"
                            class="p-1.5 text-slate-400 hover:text-red-600" aria-label="Hapus">×</button>
                </div>
            </div>
        `).join('');
    }

    function addToCart(barangId) {
        const b = barangList.find((x) => x.id === barangId);
        if (!b || b.stok <= 0) return;
        hidePosError();
        const existing = cart.find((c) => c.barang.id === barangId);
        if (existing) {
            if (existing.qty >= b.stok) return;
            existing.qty += 1;
        } else {
            cart.push({ barang: b, qty: 1 });
        }
        renderCatalog();
        renderCart();
    }

    function updateQty(barangId, delta) {
        hidePosError();
        cart = cart.map((item) => {
            if (item.barang.id !== barangId) return item;
            const next = item.qty + delta;
            if (next <= 0) return null;
            return { ...item, qty: Math.min(next, item.barang.stok) };
        }).filter(Boolean);
        renderCatalog();
        renderCart();
    }

    function setExactQty(barangId, rawVal) {
        const val = Math.floor(Number(rawVal));
        if (!Number.isFinite(val)) return;
        cart = cart.map((item) => {
            if (item.barang.id !== barangId) return item;
            return { ...item, qty: Math.max(1, Math.min(item.barang.stok, val)) };
        });
        renderCatalog();
        renderCart();
    }

    function removeFromCart(barangId) {
        cart = cart.filter((c) => c.barang.id !== barangId);
        renderCatalog();
        renderCart();
    }

    function setUangPas() {
        const total = cart.reduce((s, i) => s + i.barang.harga_jual * i.qty, 0);
        document.getElementById('pos-bayar').value = total;
        renderCart();
    }

    function showPosError(msg) {
        const el = document.getElementById('pos-error');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function hidePosError() {
        document.getElementById('pos-error').classList.add('hidden');
    }

    document.getElementById('pos-search').addEventListener('input', (e) => {
        searchQuery = e.target.value;
        renderCatalog();
    });

    document.getElementById('pos-bayar').addEventListener('input', renderCart);

    document.querySelectorAll('.pos-kat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedKat = btn.dataset.kat;
            document.querySelectorAll('.pos-kat-btn').forEach((b) => {
                const active = b.dataset.kat === selectedKat;
                b.className = `pos-kat-btn px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap shrink-0 ${active ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}`;
            });
            renderCatalog();
        });
    });

    document.querySelectorAll('.pos-metode-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            metodeBayar = btn.dataset.metode;
            document.querySelectorAll('.pos-metode-btn').forEach((b) => {
                const active = b.dataset.metode === metodeBayar;
                b.className = `pos-metode-btn py-2 text-xs font-medium rounded-lg border transition-colors ${active ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'}`;
            });
            document.getElementById('pos-tunai-box').classList.toggle('hidden', metodeBayar !== 'Tunai');
            document.getElementById('pos-kembalian-row').classList.toggle('hidden', metodeBayar !== 'Tunai');
            renderCart();
        });
    });

    document.getElementById('pos-checkout-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        hidePosError();
        const totalBelanja = cart.reduce((s, i) => s + i.barang.harga_jual * i.qty, 0);
        const bayarVal = metodeBayar === 'Tunai' ? Number(document.getElementById('pos-bayar').value || 0) : totalBelanja;

        if (cart.length === 0) {
            showPosError('Keranjang nota masih kosong.');
            return;
        }
        if (metodeBayar === 'Tunai' && bayarVal < totalBelanja) {
            showPosError('Nominal uang tunai kurang dari total belanja.');
            return;
        }

        const btn = document.getElementById('pos-submit-btn');
        btn.disabled = true;
        btn.textContent = 'Menyimpan Nota...';

        try {
            const res = await fetch(@json(route('penjualan.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    pelanggan_id: document.getElementById('pos-pelanggan').value || null,
                    metode_bayar: metodeBayar,
                    bayar: bayarVal,
                    catatan: document.getElementById('pos-catatan').value,
                    items: cart.map((c) => ({ barang_id: c.barang.id, qty: c.qty })),
                }),
            });

            const json = await res.json();
            if (!res.ok) {
                const errMsg = json.message || json.error || Object.values(json.errors || {}).flat()[0] || 'Transaksi gagal diproses.';
                showPosError(errMsg);
                return;
            }

            // Deduct stock locally so catalog reflects updated quantities immediately
            for (const c of cart) {
                const target = barangList.find((b) => b.id === c.barang.id);
                if (target) target.stok = Math.max(0, target.stok - c.qty);
            }

            cart = [];
            document.getElementById('pos-bayar').value = '';
            document.getElementById('pos-catatan').value = '';
            document.getElementById('pos-pelanggan').value = '';
            renderCatalog();
            renderCart();
            showReceiptModal(json.data);
        } catch (err) {
            showPosError('Terjadi kesalahan jaringan saat menyimpan nota.');
        } finally {
            btn.disabled = cart.length === 0;
            btn.textContent = 'Simpan & Cetak Nota';
        }
    });

    function showReceiptModal(nota) {
        document.getElementById('rcp-no-nota-top').textContent = nota.no_nota;
        const tanggalText = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
        }).format(new Date(nota.tanggal));

        const itemsHtml = nota.items.map((it) => `
            <tr>
                <td class="py-2 pr-2">
                    <div class="font-medium text-slate-900">${escapeHtml(it.barang_nama)}</div>
                    <div class="text-[11px] text-slate-500 font-mono">${escapeHtml(it.kode_sku)}</div>
                </td>
                <td class="py-2 text-right font-mono tabular-nums whitespace-nowrap">${it.qty} ${escapeHtml(it.satuan)}</td>
                <td class="py-2 text-right font-mono tabular-nums whitespace-nowrap">${window.formatRupiah(it.harga_jual_satuan)}</td>
                <td class="py-2 text-right font-mono tabular-nums font-medium text-slate-900 whitespace-nowrap">${window.formatRupiah(it.subtotal_jual)}</td>
            </tr>
        `).join('');

        const ownerProfitHtml = isOwner && typeof nota.laba_kotor === 'number'
            ? `<div class="pt-2 mt-2 border-t border-slate-200 flex justify-between text-xs text-emerald-700 font-medium">
                    <span>Estimasi Laba Kotor (Khusus Owner)</span>
                    <span class="font-mono tabular-nums">${window.formatRupiah(nota.laba_kotor)}</span>
               </div>`
            : '';

        const catatanHtml = nota.catatan
            ? `<div class="text-xs text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-200">Catatan: ${escapeHtml(nota.catatan)}</div>`
            : '';

        document.getElementById('receipt-body').innerHTML = `
            <div class="text-center pb-4 border-b border-dashed border-slate-300">
                <div class="font-display text-lg font-bold text-slate-900">TB. KARYA MANDIRI</div>
                <div class="text-xs text-slate-500 mt-0.5">Material Bangunan, Besi, Cat &amp; Sanitasi</div>
                <div class="text-xs text-slate-500 font-mono mt-2">${escapeHtml(nota.no_nota)} · ${tanggalText}</div>
            </div>
            <div class="grid grid-cols-2 gap-y-1.5 text-xs">
                <span class="text-slate-500">Pelanggan</span>
                <span class="text-right font-medium text-slate-900">${escapeHtml(nota.pelanggan_nama)}</span>
                <span class="text-slate-500">No. HP</span>
                <span class="text-right font-mono text-slate-700">${escapeHtml(nota.pelanggan_hp)}</span>
                <span class="text-slate-500">Kasir</span>
                <span class="text-right text-slate-700">${escapeHtml(nota.kasir_nama)}</span>
                <span class="text-slate-500">Pembayaran</span>
                <span class="text-right font-medium text-slate-900">${escapeHtml(nota.metode_bayar)}</span>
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
                    <tbody class="divide-y divide-slate-100">${itemsHtml}</tbody>
                </table>
            </div>
            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between font-semibold text-slate-900">
                    <span>Total Belanja</span>
                    <span class="font-mono tabular-nums">${window.formatRupiah(nota.total_jual)}</span>
                </div>
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Bayar (${escapeHtml(nota.metode_bayar)})</span>
                    <span class="font-mono tabular-nums">${window.formatRupiah(nota.bayar)}</span>
                </div>
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Kembalian</span>
                    <span class="font-mono tabular-nums">${window.formatRupiah(nota.kembalian)}</span>
                </div>
                ${ownerProfitHtml}
            </div>
            ${catatanHtml}
        `;
        document.getElementById('receipt-modal').classList.remove('hidden');
    }

    function closeReceiptModal() {
        document.getElementById('receipt-modal').classList.add('hidden');
    }

    function openQuickPelangganModal() {
        document.getElementById('quick-pelanggan-modal').classList.remove('hidden');
    }

    function closeQuickPelangganModal() {
        document.getElementById('quick-pelanggan-modal').classList.add('hidden');
    }

    document.getElementById('quick-pelanggan-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('qp-submit-btn');
        btn.disabled = true;
        try {
            const res = await fetch(@json(route('pelanggan.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    nama: document.getElementById('qp-nama').value,
                    no_hp: document.getElementById('qp-hp').value,
                    tipe: document.getElementById('qp-tipe').value,
                    alamat: '',
                }),
            });
            const json = await res.json();
            if (!res.ok) {
                showPosError(json.message || 'Gagal menambah pelanggan.');
                return;
            }
            const p = json.data;
            const select = document.getElementById('pos-pelanggan');
            const opt = new Option(`${p.nama} (${p.tipe}) — ${p.no_hp}`, p.id, true, true);
            select.add(opt);
            document.getElementById('qp-nama').value = '';
            document.getElementById('qp-hp').value = '';
            closeQuickPelangganModal();
        } finally {
            btn.disabled = false;
        }
    });

    renderCatalog();
    renderCart();
</script>
@endpush
