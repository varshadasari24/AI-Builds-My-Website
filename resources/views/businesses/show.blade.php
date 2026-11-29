@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header with Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800">Businesses</a>
                <span>/</span>
                <span class="text-slate-900">{{ $business->name }}</span>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $business->name }}</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                {{ $business->category }} in {{ $business->city }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('businesses.edit', $business) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                Edit Details
            </a>

            @if ($business->website)
                <a href="{{ route('businesses.website.editor', $business) }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                    Open Website Editor &rarr;
                </a>
            @else
                <a href="{{ route('businesses.website.generateView', $business) }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                    Generate Website &rarr;
                </a>
            @endif
        </div>
    </div>

    <!-- Conflict Warning Banner (if conflicts exist) -->
    @if ($conflictingCount > 0)
        <div class="p-6 rounded-3xl bg-amber-50 border border-amber-300 text-amber-900 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-200/80 text-amber-800 flex items-center justify-center shrink-0">
                    ⚠️
                </div>
                <div>
                    <h3 class="text-base font-bold">Conflicting Business Facts Detected</h3>
                    <p class="text-xs text-amber-800 mt-1">
                        There are {{ $conflictingCount }} conflicting values across your sources (e.g. differing phone numbers or addresses). Please resolve them before generating the final website.
                    </p>
                </div>
            </div>
            <a href="{{ route('businesses.facts.conflicts', $business) }}" class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shrink-0 transition shadow-sm">
                Resolve Conflicts Now &rarr;
            </a>
        </div>
    @endif

    <!-- Workflow Progress Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Step 1: Sources -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Step 1</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                        {{ $business->sources->count() }} Attached
                    </span>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Sources & Uploads</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    PDF price lists, brochures, storefront photos, website and social profile links.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('businesses.sources.index', $business) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 inline-flex items-center space-x-1">
                    <span>Manage Sources & Extraction</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Step 2: Facts & Verification -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Step 2</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">
                        {{ $verifiedCount }} Verified
                    </span>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Fact Verification</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Extracted facts with source attribution. Confirmed information used to build the website.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('businesses.facts.index', $business) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 inline-flex items-center space-x-1">
                    <span>Review & Verify Facts</span>
                    <span>&rarr;</span>
                </a>
                @if ($conflictingCount > 0)
                    <a href="{{ route('businesses.facts.conflicts', $business) }}" class="text-xs font-bold text-amber-600 hover:underline">
                        {{ $conflictingCount }} Conflict(s)
                    </a>
                @endif
            </div>
        </div>

        <!-- Step 3: Website Generation & Publication -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600">Step 3</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $business->website && $business->website->isPublished() ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                        {{ $business->website ? ucfirst($business->website->status) : 'Not Generated' }}
                    </span>
                </div>
                <h3 class="text-lg font-bold text-slate-900">AI Website & Publish</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Customizable structured sections, responsive live preview, and public publication.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                @if ($business->website)
                    <a href="{{ route('businesses.website.editor', $business) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 inline-flex items-center space-x-1">
                        <span>Open Editor</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('businesses.website.generateView', $business) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 inline-flex items-center space-x-1">
                        <span>Launch Generator</span>
                        <span>&rarr;</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Business Profile Details Overview Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-6">Profile Snapshot</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">City</span>
                <p class="font-medium text-slate-800 mt-1">{{ $business->city }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Phone</span>
                <p class="font-medium text-slate-800 mt-1">{{ $business->phone ?: 'Not specified' }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</span>
                <p class="font-medium text-slate-800 mt-1">{{ $business->email ?: 'Not specified' }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Website URL</span>
                <p class="font-medium text-slate-800 mt-1">
                    @if ($business->website_url)
                        <a href="{{ $business->website_url }}" target="_blank" class="text-indigo-600 hover:underline">
                            {{ parse_url($business->website_url, PHP_URL_HOST) }}
                        </a>
                    @else
                        None
                    @endif
                </p>
            </div>
        </div>

        @if ($business->address)
            <div class="mt-6 pt-6 border-t border-slate-100 text-sm">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Physical Address</span>
                <p class="font-medium text-slate-800 mt-1">{{ $business->address }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
