@extends('layouts.app')

@section('title', 'Akun Pengguna & Skema Laravel — TB. Karya Mandiri')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-slate-900">
                Akun Pengguna &amp; Skema Laravel
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Atur akun Admin Kasir / Owner serta lihat struktur 10 tabel PostgreSQL dan source code Laravel.
            </p>
        </div>

        <div class="flex items-center p-1 bg-slate-200/70 rounded-lg shrink-0 self-start sm:self-auto">
            <a href="{{ route('akun.index', ['tab' => 'akun']) }}"
               class="px-3 py-1.5 text-xs font-semibold rounded-md whitespace-nowrap {{ $tab === 'akun' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                Manajemen Akun
            </a>
            <a href="{{ route('akun.index', ['tab' => 'skema']) }}"
               class="px-3 py-1.5 text-xs font-semibold rounded-md whitespace-nowrap {{ $tab === 'skema' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                Skema 10 Tabel &amp; Kode Laravel
            </a>
        </div>
    </div>

    @if ($tab === 'akun')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                    <h3 class="font-display text-base font-semibold text-slate-900">Daftar Akun Toko</h3>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs text-slate-500">
                            <th class="text-left font-medium px-5 py-3">Nama &amp; Username</th>
                            <th class="text-left font-medium px-4 py-3">Hak Akses</th>
                            <th class="text-left font-medium px-4 py-3">Status</th>
                            <th class="text-right font-medium px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-slate-900">{{ $u->name }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ '@' . $u->username }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-semibold">
                                    <span class="{{ $u->role === 'owner' ? 'text-amber-700' : 'text-slate-700' }}">
                                        {{ $u->role === 'owner' ? 'Owner (Penuh)' : 'Admin Kasir (Tanpa Modal)' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <span class="{{ $u->is_active ? 'text-emerald-700 font-medium' : 'text-red-600' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('akun.toggle', $u) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-medium border border-slate-300 rounded-lg hover:bg-slate-50">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('akun.store') }}"
                  class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 space-y-4">
                @csrf
                <div class="flex items-center gap-2 pb-3 border-b border-slate-200">
                    <h3 class="font-display text-base font-semibold text-slate-900">+ Buat Akun Baru</h3>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}"
                           placeholder="Misal: Mas Dani (Kasir Sore)"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Username Login</label>
                    <input type="text" name="username" required value="{{ old('username') }}"
                           placeholder="dani"
                           class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Password (Min. 6 karakter)</label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Peran / Role</label>
                    <select name="role" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="kasir">Admin Kasir (Penjualan &amp; Barang Masuk, Tanpa Modal)</option>
                        <option value="owner">Owner (Akses Penuh Harga Beli &amp; Laba)</option>
                    </select>
                </div>
                <button type="submit"
                        class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg">
                    Simpan Akun Baru
                </button>
            </form>
        </div>
    @else
        <div class="space-y-4">
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <h3 class="font-display text-base font-semibold text-slate-900 mb-2">
                    Arsitektur 10 Tabel Relasional (PostgreSQL) &amp; Transaksi Atomik
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Aplikasi ini berjalan penuh di atas Laravel 12 + Blade + PostgreSQL dengan 10 tabel relasional
                    (<span class="font-mono text-xs">users, kategori, barang, pelanggan, supplier, penjualan, detail_penjualan, pembelian, detail_pembelian, kartu_stok</span>).
                    Setiap transaksi penjualan maupun barang masuk memperbarui tabel header, tabel detail, stok di tabel
                    <span class="font-mono text-xs">barang</span>, dan log audit <span class="font-mono text-xs">kartu_stok</span> secara atomik.
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50">
                    <div class="flex flex-wrap items-center gap-1.5" id="schema-file-tabs">
                        @foreach ($files as $idx => $f)
                            <button type="button" onclick="selectSchemaFile('{{ $f['key'] }}')"
                                    data-file-key="{{ $f['key'] }}"
                                    class="schema-tab-btn px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap {{ $idx === 0 ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                                {{ $f['label'] }}
                            </button>
                        @endforeach
                    </div>
                    <button type="button" onclick="copyActiveSchemaCode()" id="copy-code-btn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg whitespace-nowrap">
                        <span>Salin Kode</span>
                    </button>
                </div>
                <div>
                    <div id="schema-file-path" class="px-4 py-2 bg-slate-100 border-b border-slate-200 text-xs font-mono text-slate-600">
                        {{ $files[0]['path'] ?? '' }}
                    </div>
                    <pre id="schema-file-content" class="p-4 text-xs font-mono text-slate-800 overflow-x-auto max-h-[520px] leading-relaxed">{{ $files[0]['content'] ?? '' }}</pre>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
@if ($tab === 'skema')
<script>
    const schemaFiles = @json($files);
    let activeKey = schemaFiles[0]?.key || '';

    function selectSchemaFile(key) {
        activeKey = key;
        const found = schemaFiles.find((f) => f.key === key);
        if (!found) return;
        document.getElementById('schema-file-path').textContent = found.path;
        document.getElementById('schema-file-content').textContent = found.content;
        document.querySelectorAll('.schema-tab-btn').forEach((btn) => {
            const active = btn.dataset.fileKey === key;
            btn.className = `schema-tab-btn px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap ${active ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100'}`;
        });
    }

    function copyActiveSchemaCode() {
        const found = schemaFiles.find((f) => f.key === activeKey);
        if (!found) return;
        navigator.clipboard?.writeText(found.content);
        const btn = document.getElementById('copy-code-btn');
        btn.textContent = 'Tersalin';
        setTimeout(() => { btn.textContent = 'Salin Kode'; }, 1800);
    }
</script>
@endif
@endpush
