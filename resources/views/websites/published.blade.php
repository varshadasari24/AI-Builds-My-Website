@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Published Websites</h1>
            <p class="text-sm text-slate-500 mt-1">Live websites accessible across the public internet with dedicated URLs.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            &larr; Back to Dashboard
        </a>
    </div>

    @if ($publications->isEmpty())
        <div class="p-12 text-center rounded-3xl bg-white border border-slate-200 shadow-sm max-w-xl mx-auto my-8">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                🌐
            </div>
            <h3 class="text-xl font-bold text-slate-900">No websites published yet</h3>
            <p class="text-sm text-slate-500 mt-2">
                Generate and publish your business website to share a live, verified public URL with your customers.
            </p>
            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-md transition inline-block">
                    Go to Dashboard
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6">
            @foreach ($publications as $pub)
                @php
                    $biz = $pub->website->business;
                    $url = route('public.website.show', $pub->slug);
                @endphp

                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200 shadow-sm hover:border-slate-300 transition flex flex-col md:flex-row md:items-center md:justify-between gap-6"
                     x-data="{ copied: false }">
                    <div>
                        <div class="flex items-center space-x-3">
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ $biz->name }}
                            </h2>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                ● {{ $pub->is_active ? 'Live' : 'Offline' }}
                            </span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-3 text-xs">
                            <span class="font-mono bg-slate-100 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 select-all">
                                {{ $url }}
                            </span>
                            <button @click="navigator.clipboard.writeText('{{ $url }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-indigo-600 font-semibold hover:underline">
                                <span x-text="copied ? '✓ Copied!' : 'Copy Link'"></span>
                            </button>
                        </div>

                        <div class="mt-4 flex items-center space-x-4 text-xs text-slate-400">
                            <span>Published: {{ $pub->published_at->format('M d, Y') }}</span>
                            <span>•</span>
                            <span>Views: <strong class="text-slate-700">{{ number_format($pub->view_count) }}</strong></span>
                            <span>•</span>
                            <span>Theme: {{ ucwords(str_replace('_', ' ', $pub->website->theme)) }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 shrink-0">
                        <a href="{{ $url }}" target="_blank" class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition flex items-center space-x-1">
                            <span>Visit Site</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>

                        <a href="{{ route('businesses.website.editor', $biz) }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold border border-slate-200 hover:bg-slate-50 text-slate-700 transition">
                            Edit Content
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
