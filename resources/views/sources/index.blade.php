@extends('layouts.app')

@section('content')
<div class="space-y-8" x-data="{ activeTab: 'files' }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800">Businesses</a>
                <span>/</span>
                <a href="{{ route('businesses.show', $business) }}" class="hover:text-slate-800">{{ $business->name }}</a>
                <span>/</span>
                <span class="text-slate-900">Sources</span>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Source Ingestion & Extraction</h1>
            <p class="text-sm text-slate-500 mt-0.5">Attach PDFs, photos, and public URLs. Facts are extracted with strict source attribution.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('businesses.facts.index', $business) }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition inline-flex items-center space-x-1.5">
                <span>Review Extracted Facts</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Source Intake Cards with Tabs -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Tabs Header -->
        <div class="flex border-b border-slate-200 bg-slate-50/50 px-6 pt-4 space-x-4">
            <button @click="activeTab = 'files'" :class="activeTab === 'files' ? 'border-indigo-600 text-indigo-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 py-3 border-b-2 font-bold text-xs uppercase tracking-wider rounded-t-xl transition">
                📂 PDF & Photos Upload
            </button>
            <button @click="activeTab = 'urls'" :class="activeTab === 'urls' ? 'border-indigo-600 text-indigo-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 py-3 border-b-2 font-bold text-xs uppercase tracking-wider rounded-t-xl transition">
                🌐 Web & Social URLs
            </button>
            <button @click="activeTab = 'manual'" :class="activeTab === 'manual' ? 'border-indigo-600 text-indigo-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 py-3 border-b-2 font-bold text-xs uppercase tracking-wider rounded-t-xl transition">
                📝 Manual Notes & Price Lists
            </button>
        </div>

        <!-- Tab 1: File Upload Dropzone -->
        <div x-show="activeTab === 'files'" class="p-8">
            <form action="{{ route('businesses.sources.uploadFiles', $business) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-3xl p-8 text-center transition bg-slate-50/50">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <label for="file_input" class="cursor-pointer font-bold text-indigo-600 hover:text-indigo-500 text-sm">
                        Choose PDF documents or photographs
                    </label>
                    <p class="text-xs text-slate-500 mt-1">Supports PDF (catalogs, price sheets) and JPG, PNG, WEBP (storefronts, products) up to 10MB each.</p>
                    <input id="file_input" name="files[]" type="file" multiple required class="hidden" onchange="document.getElementById('selected-files-count').innerText = this.files.length + ' file(s) selected';">
                    <p id="selected-files-count" class="text-xs font-semibold text-emerald-600 mt-2"></p>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm transition">
                        Upload & Extract Facts
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab 2: URLs Extraction -->
        <div x-show="activeTab === 'urls'" class="p-8" style="display: none;">
            <form action="{{ route('businesses.sources.addUrl', $business) }}" method="POST" class="space-y-4 max-w-2xl">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">URL Type</label>
                        <select name="url_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="website_url">Website Page</option>
                            <option value="google_business_url">Google Business Listing</option>
                            <option value="social_url">Social Profile (Instagram / Facebook)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Public URL</label>
                        <input type="url" name="url" required placeholder="https://example.com/about"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="text-xs text-slate-500">
                    SSRF protection active. Only publicly accessible domains are resolved.
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm transition">
                        Add & Scrape URL
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab 3: Manual Text Input -->
        <div x-show="activeTab === 'manual'" class="p-8" style="display: none;">
            <form action="{{ route('businesses.sources.addManualText', $business) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Label / Title (Optional)</label>
                    <input type="text" name="label" placeholder="e.g. Summer Price List or Service Schedule"
                           class="w-full max-w-md px-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Text Content / Copied Pricing</label>
                    <textarea name="manual_text" rows="5" required placeholder="Paste menu items, rates, operational hours, or certifications here..."
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm transition">
                        Parse Text & Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attached Sources Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Attached Sources ({{ $sources->count() }})</h2>
            <span class="text-xs text-slate-500">All facts retain a reference to these sources</span>
        </div>

        @if ($sources->isEmpty())
            <div class="p-12 text-center text-sm text-slate-500">
                No sources added yet. Upload a PDF or add a website link above.
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($sources as $source)
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/50 transition">
                        <div class="flex items-start space-x-4">
                            <!-- Icon -->
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 font-bold text-xs uppercase">
                                @if ($source->type === 'pdf')
                                    PDF
                                @elseif ($source->type === 'image')
                                    IMG
                                @elseif ($source->type === 'website_url')
                                    WEB
                                @elseif ($source->type === 'google_business_url')
                                    GMB
                                @elseif ($source->type === 'social_url')
                                    SOC
                                @else
                                    TXT
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center space-x-2">
                                    <h4 class="text-sm font-bold text-slate-900">
                                        {{ $source->original_filename ?: $source->path_or_url }}
                                    </h4>
                                    <!-- Status Badge -->
                                    @if ($source->isCompleted())
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                            Completed
                                        </span>
                                    @elseif ($source->isFailed())
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700" title="{{ $source->error_message }}">
                                            Failed
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 animate-pulse">
                                            {{ ucfirst($source->extraction_status) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="text-xs text-slate-400 mt-1 flex items-center space-x-3">
                                    <span>Type: {{ strtoupper($source->type) }}</span>
                                    @if ($source->file_size)
                                        <span>• {{ $source->formatted_file_size }}</span>
                                    @endif
                                    <span>• Facts Extracted: {{ $source->facts->count() }}</span>
                                </div>

                                @if ($source->error_message)
                                    <p class="text-xs text-rose-600 mt-1">
                                        {{ $source->error_message }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center space-x-2 shrink-0">
                            <form action="{{ route('businesses.sources.reprocess', [$business, $source]) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-white transition" title="Re-run AI extraction">
                                    Re-extract
                                </button>
                            </form>

                            <form action="{{ route('businesses.sources.destroy', [$business, $source]) }}" method="POST" onsubmit="return confirm('Remove this source and its unconfirmed facts?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
