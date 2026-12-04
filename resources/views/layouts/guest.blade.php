<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — TB. Karya Mandiri')</title>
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
        </style>
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-amber-100 selection:text-slate-900">
    @yield('content')
    @stack('scripts')
</body>
</html>
