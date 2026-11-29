@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 space-y-8" x-data="{ generating: false, selectedTheme: 'corporate_clean', primaryColor: '#2563eb' }">
    <!-- Header -->
    <div>
        <a href="{{ route('businesses.show', $business) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 inline-flex items-center space-x-1 mb-2">
            <span>&larr; Back to {{ $business->name }}</span>
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">AI Website Generator</h1>
        <p class="text-sm text-slate-500 mt-0.5">Generate a complete, responsive business website strictly adhering to verified facts.</p>
    </div>

    <!-- Readiness & Verification Check -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
        <h2 class="text-lg font-bold text-slate-900">Fact Verification Pre-Flight Check</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Verified Facts Metric -->
            <div class="p-5 rounded-2xl {{ $verifiedFacts->count() > 0 ? 'bg-emerald-50 border border-emerald-200' : 'bg-rose-50 border border-rose-200' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider {{ $verifiedFacts->count() > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        Verified Facts
                    </span>
                    <span class="text-lg">{{ $verifiedFacts->count() > 0 ? '✓' : '✗' }}</span>
                </div>
                <div class="text-2xl font-black mt-2 {{ $verifiedFacts->count() > 0 ? 'text-emerald-900' : 'text-rose-900' }}">
                    {{ $verifiedFacts->count() }} Facts
                </div>
                <p class="text-xs mt-1 {{ $verifiedFacts->count() > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    {{ $verifiedFacts->count() > 0 ? 'Sufficient verified data to populate sections.' : 'Must have at least 1 verified fact.' }}
                </p>
            </div>

            <!-- Conflicts Check -->
            <div class="p-5 rounded-2xl {{ $conflictingFacts->count() === 0 ? 'bg-emerald-50 border border-emerald-200' : 'bg-amber-50 border border-amber-300' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider {{ $conflictingFacts->count() === 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                        Conflict Status
                    </span>
                    <span class="text-lg">{{ $conflictingFacts->count() === 0 ? '✓' : '⚠️' }}</span>
                </div>
                <div class="text-2xl font-black mt-2 {{ $conflictingFacts->count() === 0 ? 'text-emerald-900' : 'text-amber-900' }}">
                    {{ $conflictingFacts->count() }} Conflicts
                </div>
                <p class="text-xs mt-1 {{ $conflictingFacts->count() === 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $conflictingFacts->count() === 0 ? 'Zero contradictions detected.' : 'Unresolved conflicts must be settled.' }}
                </p>
            </div>

            <!-- Photos Check -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        Visual Assets
                    </span>
                    <span class="text-lg">📷</span>
                </div>
                <div class="text-2xl font-black text-slate-900 mt-2">
                    {{ $images->count() }} Photo(s)
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $images->count() > 0 ? 'Photo showcase section will be automatically built.' : 'Optional: upload photos in Sources.' }}
                </p>
            </div>
        </div>

        @if (!$canGenerate)
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between text-xs text-amber-900">
                <span>Please verify business facts or resolve conflicts before launching generation.</span>
                <a href="{{ $conflictingFacts->count() > 0 ? route('businesses.facts.conflicts', $business) : route('businesses.facts.index', $business) }}" class="font-bold underline text-amber-800">
                    Go to Verification &rarr;
                </a>
            </div>
        @endif
    </div>

    <!-- Theme & Generation Configuration -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <form action="{{ route('businesses.website.generate', $business) }}" method="POST" @submit="generating = true" class="space-y-8">
            @csrf

            <!-- Theme Selection -->
            <div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Select Visual Theme</h3>
                <p class="text-xs text-slate-500 mb-4">Choose a design palette that matches your brand personality.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Theme 1 -->
                    <label class="relative p-5 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                           :class="selectedTheme === 'corporate_clean' ? 'border-indigo-600 bg-indigo-50/20' : 'border-slate-200 hover:border-slate-300'">
                        <input type="radio" name="theme" value="corporate_clean" x-model="selectedTheme" class="hidden">
                        <div>
                            <div class="flex space-x-1.5 mb-3">
                                <span class="w-4 h-4 rounded-full bg-blue-600"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-900"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-100 border border-slate-300"></span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900">Corporate Clean</h4>
                            <p class="text-xs text-slate-500 mt-1">Professional, balanced, crisp corporate layout.</p>
                        </div>
                    </label>

                    <!-- Theme 2 -->
                    <label class="relative p-5 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                           :class="selectedTheme === 'warm_artisan' ? 'border-indigo-600 bg-indigo-50/20' : 'border-slate-200 hover:border-slate-300'">
                        <input type="radio" name="theme" value="warm_artisan" x-model="selectedTheme" class="hidden">
                        <div>
                            <div class="flex space-x-1.5 mb-3">
                                <span class="w-4 h-4 rounded-full bg-amber-700"></span>
                                <span class="w-4 h-4 rounded-full bg-stone-800"></span>
                                <span class="w-4 h-4 rounded-full bg-[#fefcf8] border border-amber-200"></span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900">Warm Artisan</h4>
                            <p class="text-xs text-slate-500 mt-1">Earth tones, bakeries, cafes, studios, craft.</p>
                        </div>
                    </label>

                    <!-- Theme 3 -->
                    <label class="relative p-5 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                           :class="selectedTheme === 'modern_dark' ? 'border-indigo-600 bg-indigo-50/20' : 'border-slate-200 hover:border-slate-300'">
                        <input type="radio" name="theme" value="modern_dark" x-model="selectedTheme" class="hidden">
                        <div>
                            <div class="flex space-x-1.5 mb-3">
                                <span class="w-4 h-4 rounded-full bg-indigo-500"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-950"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-800"></span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900">Modern Dark</h4>
                            <p class="text-xs text-slate-500 mt-1">High-tech, nightlife, agency, premium feel.</p>
                        </div>
                    </label>

                    <!-- Theme 4 -->
                    <label class="relative p-5 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                           :class="selectedTheme === 'vibrant_retail' ? 'border-indigo-600 bg-indigo-50/20' : 'border-slate-200 hover:border-slate-300'">
                        <input type="radio" name="theme" value="vibrant_retail" x-model="selectedTheme" class="hidden">
                        <div>
                            <div class="flex space-x-1.5 mb-3">
                                <span class="w-4 h-4 rounded-full bg-rose-600"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-900"></span>
                                <span class="w-4 h-4 rounded-full bg-pink-50"></span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900">Vibrant Retail</h4>
                            <p class="text-xs text-slate-500 mt-1">Energetic, boutique, high-contrast, bold.</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Color & Typography Controls -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Accent Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="primary_color" x-model="primaryColor" class="w-10 h-10 rounded-xl cursor-pointer border border-slate-300 p-1 bg-white">
                        <input type="text" x-model="primaryColor" class="w-32 px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs uppercase text-slate-800">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Typography Family</label>
                    <select name="font_family" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="sans">Instrument Sans (Modern Clean)</option>
                        <option value="serif">Playfair Serif (Editorial Luxury)</option>
                        <option value="mono">JetBrains Mono (Technical Minimalist)</option>
                    </select>
                </div>
            </div>

            <!-- Launch Button -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs text-slate-400">
                    Powered by Google Gemini 1.5 Flash • Server-side secure orchestration
                </span>

                <button type="submit" :disabled="!{{ $canGenerate ? 'true' : 'false' }} || generating"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 disabled:bg-slate-300 text-white font-bold text-sm shadow-md shadow-indigo-600/20 transition flex items-center justify-center space-x-2">
                    <template x-if="generating">
                        <span class="inline-flex items-center space-x-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Synthesizing Verified Facts...</span>
                        </span>
                    </template>
                    <template x-if="!generating">
                        <span>⚡ Generate Website Now</span>
                    </template>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
