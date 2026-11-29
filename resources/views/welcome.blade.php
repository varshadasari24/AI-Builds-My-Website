<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Builds My Website - Authentic AI Website Generator for Local Businesses</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-100 bg-slate-950 selection:bg-indigo-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="border-b border-slate-800/80 bg-slate-950/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-violet-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-white">AI Builds <span class="text-indigo-400">My Website</span></span>
            </div>

            <nav class="flex items-center space-x-4 sm:space-x-6 text-sm font-semibold">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-indigo-600 hover:bg-indigo-500 text-white transition shadow-sm">
                            Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-300 hover:text-white transition">Sign In</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-indigo-600 hover:bg-indigo-500 text-white transition shadow-sm shadow-indigo-500/25">
                            Get Started Free
                        </a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-20 pb-28 lg:pt-32 lg:pb-36 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(99,102,241,0.25),rgba(255,255,255,0))]"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full text-xs font-semibold bg-indigo-950/80 text-indigo-300 border border-indigo-700/50 mb-8 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                <span>The Golden Rule: Never Invent Business Facts</span>
            </div>

            <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-white max-w-5xl mx-auto leading-tight">
                Turn your documents, photos & URLs into a <span class="bg-gradient-to-r from-indigo-400 via-sky-300 to-indigo-300 bg-clip-text text-transparent">verified business website</span>.
            </h1>

            <p class="mt-8 text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Feed in PDFs, price lists, Instagram links, and storefront photos. Our AI engine extracts hard facts, resolves contradictions with you, and builds a production-grade website in minutes.
            </p>

            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold text-base shadow-xl shadow-indigo-600/30 transition transform hover:-translate-y-0.5">
                    Build My Website Now &rarr;
                </a>
                <a href="#workflow" class="w-full sm:w-auto px-8 py-4 rounded-xl border border-slate-700 bg-slate-900/60 hover:bg-slate-800 text-slate-200 font-semibold text-base transition">
                    Explore Verification Engine
                </a>
            </div>

            <!-- Dashboard Preview Card -->
            <div class="mt-20 rounded-2xl border border-slate-800 bg-slate-900/70 p-3 shadow-2xl backdrop-blur-xl">
                <div class="rounded-xl border border-slate-800/80 bg-slate-950 p-6 sm:p-8 text-left">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4 mb-6">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span class="ml-4 text-xs font-mono text-slate-400">verification-engine // live-fact-attribution</span>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded bg-emerald-950 text-emerald-400 border border-emerald-800/60 font-semibold">
                            Zero Hallucinations
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div class="p-4 rounded-xl bg-slate-900/90 border border-slate-800">
                            <div class="text-indigo-400 font-mono font-bold">1. Intake Sources</div>
                            <div class="text-slate-300 mt-2">PDF catalogs, Google Business listing, storefront photos, and social profile links.</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-900/90 border border-slate-800">
                            <div class="text-amber-400 font-mono font-bold">2. Conflict Resolution</div>
                            <div class="text-slate-300 mt-2">Discrepant phone numbers or addresses are flagged. You choose the authentic one.</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-900/90 border border-slate-800">
                            <div class="text-emerald-400 font-mono font-bold">3. Public Publication</div>
                            <div class="text-slate-300 mt-2">Generated with structured Blade templates, live preview editor, and unique slug URL.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Pillars Section -->
    <section id="workflow" class="py-24 border-t border-slate-800 bg-slate-900/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-400">Engine Architecture</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">
                    Why Business Owners Trust Our AI
                </h2>
                <p class="text-slate-400 mt-4 text-base">
                    Generic AI tools hallucinate fake services, bogus phone numbers, and fantasy reviews. We strictly guarantee fact fidelity.
                </p>
            </div>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Pillar 1 -->
                <div class="p-8 rounded-2xl bg-slate-900 border border-slate-800 relative">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Full Source Attribution</h3>
                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Every single phone number, service, and hour item is tagged to its exact source file or URL (e.g. "Page 3 of brochure.pdf").
                    </p>
                </div>

                <!-- Pillar 2 -->
                <div class="p-8 rounded-2xl bg-slate-900 border border-slate-800 relative">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Interactive Conflict Resolver</h3>
                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        When Google Business has one phone number and your PDF flyer has another, the system presents both side-by-side for you to confirm.
                    </p>
                </div>

                <!-- Pillar 3 -->
                <div class="p-8 rounded-2xl bg-slate-900 border border-slate-800 relative">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Section-Specific AI Regeneration</h3>
                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Refine your Hero or About section on demand with personalized instructions without wiping out the rest of your website.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-800 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <strong>AI Builds My Website</strong> • Websites.co.in Full Stack Development Assignment
            </div>
            <div class="flex items-center space-x-6 text-slate-400">
                <a href="{{ route('login') }}" class="hover:text-white">Sign In</a>
                <a href="{{ route('register') }}" class="hover:text-white">Register</a>
            </div>
        </div>
    </footer>

</body>
</html>
