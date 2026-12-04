@extends('layouts.guest')

@section('title', 'Masuk — TB. Karya Mandiri')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4 lg:p-8">
    <div class="w-full max-w-5xl bg-white border border-slate-200 rounded-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch">
        <div class="lg:col-span-6 relative bg-slate-900 min-h-[260px] lg:min-h-[540px]">
            <img src="{{ asset('images/hardware_store_counter.jpg') }}"
                 alt="Suasana meja kasir dan rak material toko bangunan"
                 onerror="this.style.display='none'; document.getElementById('login-hero-fallback').classList.remove('hidden');"
                 class="w-full h-full object-cover">
            <div id="login-hero-fallback" class="hidden w-full h-full flex flex-col items-center justify-center p-8 text-slate-300 bg-slate-900">
                <p class="font-display text-lg font-semibold text-white">TB. Karya Mandiri</p>
                <p class="text-sm text-slate-400">Sistem Kasir &amp; Inventori Material</p>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent flex flex-col justify-end p-6 lg:p-8">
                <div class="flex items-center gap-2 text-amber-400 text-xs font-medium mb-2">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 12-8.373 8.373a1 1 0 1 1-3-3L12 9"/><path d="m18 15 4-4"/><path d="m21.5 11.5-1.914-1.914A2 2 0 0 1 19 8.172V7l-2.26-2.26a6 6 0 0 0-4.202-1.756L9 2.96l.92.82A6.18 6.18 0 0 1 12 8.4V10l2 2h1.172a2 2 0 0 1 1.414.586L18.5 14.5"/></svg>
                    <span>Sistem Kasir &amp; Stok Toko Bangunan</span>
                </div>
                <h1 class="font-display text-2xl lg:text-3xl font-bold text-white tracking-tight text-balance">
                    TB. Karya Mandiri
                </h1>
                <p class="text-sm text-slate-200 mt-2 max-w-md leading-relaxed">
                    Pencatatan nota penjualan, stok material otomatis, data pelanggan tukang dan kontraktor, serta laporan laba khusus Owner.
                </p>
            </div>
        </div>

        <div class="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="mb-8">
                    <h2 class="font-display text-xl font-bold text-slate-900">Masuk ke Aplikasi Kasir</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Gunakan akun Owner atau Admin Kasir sesuai hak akses toko.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Username
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <input id="username"
                                   name="username"
                                   type="text"
                                   value="{{ old('username') }}"
                                   placeholder="Contoh: owner atau kasir"
                                   autocomplete="username"
                                   required
                                   class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required
                                   class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full mt-2 inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                        <span>Masuk Sistem</span>
                    </button>
                </form>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-200">
                <p class="text-xs font-medium text-slate-500 mb-3">
                    Akun Demo (Data &amp; Harga Dummy untuk Pengujian)
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" onclick="fillDemo('kasir', 'kasir123')"
                            class="text-left p-3 border border-slate-200 hover:border-slate-400 rounded-lg transition-colors bg-slate-50/70">
                        <div class="text-sm font-semibold text-slate-900">Admin Kasir</div>
                        <div class="text-xs text-slate-500 mt-0.5 font-mono">kasir / kasir123</div>
                        <div class="text-xs text-slate-500 mt-1">Penjualan &amp; barang masuk (tanpa modal)</div>
                    </button>

                    <button type="button" onclick="fillDemo('owner', 'owner123')"
                            class="text-left p-3 border border-slate-200 hover:border-amber-500 rounded-lg transition-colors bg-amber-50/40">
                        <div class="text-sm font-semibold text-slate-900">Owner Toko</div>
                        <div class="text-xs text-slate-600 mt-0.5 font-mono">owner / owner123</div>
                        <div class="text-xs text-slate-500 mt-1">Akses penuh harga beli &amp; laporan laba</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(user, pass) {
        document.getElementById('username').value = user;
        document.getElementById('password').value = pass;
    }
</script>
@endpush
