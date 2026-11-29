@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header with Quick Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Your Businesses</h1>
            <p class="text-sm text-slate-500 mt-1">Manage business materials, verified facts, and AI-generated websites.</p>
        </div>
        <div>
            <a href="{{ route('businesses.create') }}" class="inline-flex items-center space-x-2 px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-md shadow-indigo-600/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add New Business</span>
            </a>
        </div>
    </div>

    <!-- Stat Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Businesses</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalBusinesses }}</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sources Processed</span>
            <div class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $totalSources }}</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Verified Facts</span>
            <div class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $totalVerifiedFacts }}</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Published Sites</span>
            <div class="text-3xl font-extrabold text-violet-600 mt-2">{{ $totalPublishedSites }}</div>
        </div>
    </div>

    <!-- Businesses List -->
    @if ($businesses->isEmpty())
        <!-- Empty State -->
        <div class="p-12 text-center rounded-3xl bg-white border border-slate-200 shadow-sm max-w-xl mx-auto my-8">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">No businesses yet</h3>
            <p class="text-sm text-slate-500 mt-2">
                Get started by creating your first business profile. You can then upload PDFs, photos, and links to generate your site.
            </p>
            <div class="mt-6">
                <a href="{{ route('businesses.create') }}" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-md transition inline-block">
                    Create Your First Business
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6">
            @foreach ($businesses as $biz)
                @php
                    $verifiedCount = $biz->facts->where('verification_status', 'verified')->count();
                    $conflictingCount = $biz->facts->where('verification_status', 'conflicting')->count();
                    $sourceCount = $biz->sources->count();
                    $isPublished = $biz->website && $biz->website->isPublished();
                @endphp

                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200 hover:border-slate-300 shadow-sm transition">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <div class="flex items-center space-x-3">
                                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                                    <a href="{{ route('businesses.show', $biz) }}" class="hover:text-indigo-600 transition">
                                        {{ $biz->name }}
                                    </a>
                                </h2>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $biz->city }}
                                </span>
                                @if ($biz->category)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                                        {{ $biz->category }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-slate-500 mt-2 max-w-2xl line-clamp-2">
                                {{ $biz->description ?: 'No description provided yet.' }}
                            </p>

                            <!-- Facts & Sources Micro Bar -->
                            <div class="mt-4 flex flex-wrap items-center gap-4 text-xs">
                                <span class="inline-flex items-center space-x-1.5 text-slate-600">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                    <span><strong>{{ $sourceCount }}</strong> Source(s)</span>
                                </span>

                                <span class="inline-flex items-center space-x-1.5 text-emerald-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span><strong>{{ $verifiedCount }}</strong> Verified Facts</span>
                                </span>

                                @if ($conflictingCount > 0)
                                    <a href="{{ route('businesses.facts.conflicts', $biz) }}" class="inline-flex items-center space-x-1.5 text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md font-semibold hover:bg-amber-100 transition">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                        <span>⚠️ <strong>{{ $conflictingCount }}</strong> Conflict(s) Need Review</span>
                                    </a>
                                @endif

                                @if ($isPublished)
                                    <span class="inline-flex items-center space-x-1.5 text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                        <span>Live on Web</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            <a href="{{ route('businesses.sources.index', $biz) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                                Add Sources
                            </a>
                            <a href="{{ route('businesses.facts.index', $biz) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                                Review Facts
                            </a>

                            @if ($biz->website)
                                <a href="{{ route('businesses.website.editor', $biz) }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                                    Open Editor
                                </a>
                                @if ($isPublished)
                                    <a href="{{ route('public.website.show', $biz->website->publication->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition flex items-center space-x-1">
                                        <span>View Live</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('businesses.website.generateView', $biz) }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                                    Generate Website
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
