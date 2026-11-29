<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $business->name ?? 'Business Website' }} - {{ $business->city ?? '' }}</title>
    <meta name="description" content="{{ $business->description ?? 'Official website of ' . ($business->name ?? 'our business') }}">

    <!-- OpenGraph / Social Metadata -->
    <meta property="og:title" content="{{ $business->name ?? '' }}">
    <meta property="og:description" content="{{ $business->description ?? '' }}">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|playfair-display:500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-color: {{ $primaryColor ?? '#2563eb' }};
        }
        .theme-corporate_clean {
            --bg-canvas: #ffffff;
            --text-main: #0f172a;
            --text-muted: #475569;
            --card-bg: #f8fafc;
            --card-border: #e2e8f0;
        }
        .theme-warm_artisan {
            --bg-canvas: #fefcf8;
            --text-main: #332014;
            --text-muted: #6e5544;
            --card-bg: #f7f1e6;
            --card-border: #e8ded1;
        }
        .theme-modern_dark {
            --bg-canvas: #090d16;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --card-bg: #131b2e;
            --card-border: #1e293b;
        }
        .theme-vibrant_retail {
            --bg-canvas: #fafafa;
            --text-main: #18181b;
            --text-muted: #52525b;
            --card-bg: #ffffff;
            --card-border: #f43f5e20;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: #ffffff;
        }
        .btn-primary:hover {
            filter: brightness(0.92);
        }
        .text-brand {
            color: var(--primary-color);
        }
        .bg-brand-soft {
            background-color: color-mix(in srgb, var(--primary-color) 10%, transparent);
        }
        .border-brand {
            border-color: var(--primary-color);
        }
    </style>
</head>
<body class="theme-{{ $theme ?? 'corporate_clean' }} font-{{ $fontFamily ?? 'sans' }} antialiased min-h-screen flex flex-col bg-[var(--bg-canvas)] text-[var(--text-main)]">

    <!-- Public Header / Navbar -->
    <header class="sticky top-0 z-40 bg-[var(--bg-canvas)]/90 backdrop-blur-md border-b border-[var(--card-border)]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="#hero" class="text-2xl font-bold tracking-tight text-[var(--text-main)] flex items-center space-x-2">
                <span class="w-3 h-3 rounded-full" style="background-color: var(--primary-color)"></span>
                <span>{{ $business->name }}</span>
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-[var(--text-muted)]">
                <a href="#about" class="hover:text-[var(--text-main)] transition">About</a>
                <a href="#services" class="hover:text-[var(--text-main)] transition">Services</a>
                <a href="#contact" class="hover:text-[var(--text-main)] transition">Contact</a>
                <a href="#contact" class="btn-primary text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm transition">
                    Inquire Now
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Site Sections -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Verified Badge & Footer Bar -->
    <div class="border-t border-[var(--card-border)] bg-[var(--card-bg)] py-4 text-center text-xs text-[var(--text-muted)]">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                    ✓ Verified Business Profile
                </span>
                <span>{{ $business->name }} • {{ $business->city }}</span>
            </div>
            <div>
                Built with <a href="{{ route('home') }}" class="underline font-semibold text-brand">AI Builds My Website</a>
            </div>
        </div>
    </div>

</body>
</html>
