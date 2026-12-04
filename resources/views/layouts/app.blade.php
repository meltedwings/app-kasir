<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TB. Karya Mandiri — Kasir & Stok Bangunan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-display: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
                --font-sans: "DM Sans", ui-sans-serif, system-ui, sans-serif;
                --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
            }
        </style>
        <style>
            body { font-family: "DM Sans", ui-sans-serif, system-ui, sans-serif; background-color: #f8fafc; color: #0f172a; }
            h1, h2, h3, h4, .font-display { font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; }
            .tabular-nums { font-variant-numeric: tabular-nums; }
            @media print {
                .no-print { display: none !important; }
                body { background: #ffffff !important; }
            }
        </style>
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-amber-100 selection:text-slate-900">
@php
    $user = auth()->user();
    $isOwner = $user?->isOwner() ?? false;
    $navItems = [
        ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => 'Ringkasan', 'ownerOnly' => false, 'icon' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>'],
        ['route' => 'kasir.index', 'pattern' => 'kasir.*', 'label' => 'Kasir (Penjualan)', 'ownerOnly' => false, 'icon' => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>'],
        ['route' => 'penjualan.index', 'pattern' => 'penjualan.*', 'label' => 'Riwayat Penjualan', 'ownerOnly' => false, 'icon' => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>'],
        ['route' => 'pembelian.index', 'pattern' => 'pembelian.*', 'label' => 'Barang Masuk', 'ownerOnly' => false, 'icon' => '<path d="M16 16h6"/><path d="M19 13v6"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>'],
        ['route' => 'stok.index', 'pattern' => 'stok.*', 'label' => 'Stok & Kategori', 'ownerOnly' => false, 'icon' => '<path d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3-4.03 2.42Z"/><path d="m7 16.5-4.74-2.85"/><path d="m7 16.5 5-3"/><path d="M7 16.5v5.17"/><path d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5l-5 3Z"/><path d="m17 16.5-5-3"/><path d="m17 16.5 4.74-2.85"/><path d="M17 16.5v5.17"/><path d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0l-3 1.8Z"/><path d="M12 8 7.26 5.15"/><path d="m12 8 4.74-2.85"/><path d="M12 13.5V8"/>'],
        ['route' => 'mitra.index', 'pattern' => 'mitra.*', 'label' => 'Pelanggan & Supplier', 'ownerOnly' => false, 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['route' => 'laporan.index', 'pattern' => 'laporan.*', 'label' => 'Laporan Laba', 'ownerOnly' => true, 'icon' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>'],
        ['route' => 'akun.index', 'pattern' => 'akun.*', 'label' => 'Akun & Skema', 'ownerOnly' => true, 'icon' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>'],
    ];
    $visibleNav = array_filter($navItems, fn ($item) => !$item['ownerOnly'] || $isOwner);
    $currentLabel = 'Ringkasan';
    foreach ($visibleNav as $item) {
        if (request()->routeIs($item['pattern'])) {
            $currentLabel = $item['label'];
            break;
        }
    }
@endphp

<div class="min-h-screen bg-slate-50 flex">
    {{-- Desktop Sidebar --}}
    <aside class="no-print hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-slate-900 text-slate-200 border-r border-slate-800">
        <div class="h-16 px-5 flex items-center gap-2.5 border-b border-slate-800 shrink-0">
            <svg class="w-5 h-5 text-amber-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 12-8.373 8.373a1 1 0 1 1-3-3L12 9"/><path d="m18 15 4-4"/><path d="m21.5 11.5-1.914-1.914A2 2 0 0 1 19 8.172V7l-2.26-2.26a6 6 0 0 0-4.202-1.756L9 2.96l.92.82A6.18 6.18 0 0 1 12 8.4V10l2 2h1.172a2 2 0 0 1 1.414.586L18.5 14.5"/></svg>
            <span class="font-display text-base font-bold text-white tracking-tight whitespace-nowrap truncate">
                TB. Karya Mandiri
            </span>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach ($visibleNav as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap {{ $active ? 'bg-amber-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            <div class="font-medium text-slate-200 truncate">{{ $user?->name }}</div>
            <div class="mt-0.5 text-slate-400">
                {{ $isOwner ? 'Owner (Akses Penuh)' : 'Admin Kasir (Tanpa Modal)' }}
            </div>
        </div>
    </aside>

    {{-- Mobile Sidebar Drawer --}}
    <div id="mobile-nav-drawer" class="no-print hidden fixed inset-0 z-50 lg:hidden flex">
        <div onclick="toggleMobileNav(false)" class="fixed inset-0 bg-slate-950/50"></div>
        <aside class="relative w-64 max-w-[80vw] bg-slate-900 text-slate-200 flex flex-col z-10">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 12-8.373 8.373a1 1 0 1 1-3-3L12 9"/><path d="m18 15 4-4"/><path d="m21.5 11.5-1.914-1.914A2 2 0 0 1 19 8.172V7l-2.26-2.26a6 6 0 0 0-4.202-1.756L9 2.96l.92.82A6.18 6.18 0 0 1 12 8.4V10l2 2h1.172a2 2 0 0 1 1.414.586L18.5 14.5"/></svg>
                    <span class="font-display text-base font-bold text-white">TB. Karya Mandiri</span>
                </div>
                <button type="button" onclick="toggleMobileNav(false)" class="p-1.5 text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @foreach ($visibleNav as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium whitespace-nowrap {{ $active ? 'bg-amber-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>
    </div>

    {{-- Main Content Area --}}
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <header class="no-print h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMobileNav(true)" aria-label="Buka menu navigasi"
                        class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                </button>
                <div class="text-sm text-slate-500 truncate">
                    <span class="hidden sm:inline">TB. Karya Mandiri</span>
                    <span class="hidden sm:inline mx-2 text-slate-300">/</span>
                    <span class="font-semibold text-slate-900">{{ $currentLabel }}</span>
                </div>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <div class="hidden sm:block text-right text-xs">
                    <span class="font-semibold text-slate-900">{{ $user?->name }}</span>
                    <span class="mx-1.5 text-slate-300">·</span>
                    <span class="{{ $isOwner ? 'text-amber-700 font-medium' : 'text-slate-600' }}">
                        {{ $isOwner ? 'Owner' : 'Admin Kasir' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors whitespace-nowrap shrink-0">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="no-print p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="no-print p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleMobileNav(open) {
        const el = document.getElementById('mobile-nav-drawer');
        if (!el) return;
        el.classList.toggle('hidden', !open);
    }
    window.formatRupiah = function(value) {
        const num = Number(value);
        if (!Number.isFinite(num)) return 'Rp 0';
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(num);
    };
</script>
@stack('scripts')
</body>
</html>
