@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    viewport: 'desktop',
    selectedSection: null,
    regenerateModal: false,
    activeSectionId: null,
    activeSectionType: '',
    publishModal: false
}">
    <!-- Header with Breadcrumbs & Top Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800">Businesses</a>
                <span>/</span>
                <a href="{{ route('businesses.show', $business) }}" class="hover:text-slate-800">{{ $business->name }}</a>
                <span>/</span>
                <span class="text-slate-900">Website Editor</span>
            </div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $business->name }}</h1>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $website->isPublished() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                    {{ $website->isPublished() ? 'Published Live' : 'Draft Generated' }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Viewport Switcher -->
            <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs font-semibold text-slate-600">
                <button @click="viewport = 'desktop'" :class="viewport === 'desktop' ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition">
                    🖥️ Desktop
                </button>
                <button @click="viewport = 'tablet'" :class="viewport === 'tablet' ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition">
                    📱 Tablet
                </button>
                <button @click="viewport = 'mobile'" :class="viewport === 'mobile' ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition">
                    📲 Mobile
                </button>
            </div>

            <a href="{{ route('businesses.website.preview', $business) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 hover:bg-slate-50 text-slate-700 transition flex items-center space-x-1">
                <span>Open Preview Tab</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>

            @if ($website->isPublished())
                <a href="{{ route('public.website.show', $website->publication->slug) }}" target="_blank" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
                    🌐 Visit Live Site
                </a>
                <form action="{{ route('businesses.website.unpublish', $business) }}" method="POST" class="inline" onsubmit="return confirm('Unpublish website from public web?');">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-rose-200 transition">
                        Unpublish
                    </button>
                </form>
            @endif

            <button @click="publishModal = true" class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white shadow-md shadow-indigo-600/20 transition">
                🚀 {{ $website->isPublished() ? 'Update Publication' : 'Publish Website' }}
            </button>
        </div>
    </div>

    <!-- Clarification Questions Notification (if any) -->
    @if (!empty($website->clarification_questions) && is_array($website->clarification_questions))
        <div class="p-6 rounded-3xl bg-amber-50 border border-amber-300 text-amber-900 shadow-sm">
            <h3 class="text-sm font-bold flex items-center space-x-2">
                <span>⚠️ AI Clarification Needed (Missing Business Facts)</span>
            </h3>
            <ul class="list-disc list-inside text-xs mt-2 space-y-1 text-amber-800">
                @foreach ($website->clarification_questions as $q)
                    <li>{{ $q }}</li>
                @endforeach
            </ul>
            <div class="mt-3">
                <a href="{{ route('businesses.facts.index', $business) }}" class="text-xs font-bold underline text-amber-900">
                    Add verified facts in Fact Review &rarr;
                </a>
            </div>
        </div>
    @endif

    <!-- Split-Screen Editor Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Panel: Sections & Controls (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Website Sections ({{ $website->sections->count() }})</h2>
                    <span class="text-[11px] text-slate-400">Toggle or edit content</span>
                </div>

                <div class="space-y-3">
                    @foreach ($website->sections as $section)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 hover:border-slate-300 transition" x-data="{ expanded: false }">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <!-- Visibility toggle form -->
                                    <form action="{{ route('businesses.website.sections.toggle', [$business, $section]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-5 h-5 rounded flex items-center justify-center border {{ $section->is_visible ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-transparent' }} text-xs transition" title="Toggle section visibility">
                                            ✓
                                        </button>
                                    </form>

                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900">
                                            {{ ucwords($section->section_type) }}
                                        </h4>
                                        <span class="text-[11px] text-slate-400">
                                            {{ $section->title ?: 'No heading' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <!-- AI Regenerate Section Button -->
                                    <button @click="activeSectionId = {{ $section->id }}; activeSectionType = '{{ $section->section_type }}'; regenerateModal = true;"
                                            class="px-2.5 py-1 rounded-lg text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition" title="Regenerate this section with AI">
                                        ✨ Regenerate
                                    </button>

                                    <button @click="expanded = !expanded" class="p-1 rounded-lg text-slate-400 hover:text-slate-700">
                                        <span x-text="expanded ? '▲' : '▼'"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- Expanded Section Editor Form -->
                            <div x-show="expanded" class="mt-4 pt-4 border-t border-slate-200 space-y-4" style="display: none;">
                                <form action="{{ route('businesses.website.sections.update', [$business, $section]) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Section Title</label>
                                        <input type="text" name="title" value="{{ $section->title }}"
                                               class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Subtitle / Tagline</label>
                                        <input type="text" name="subtitle" value="{{ $section->subtitle }}"
                                               class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Structured Content (JSON)</label>
                                        <textarea name="content_json" rows="6" required
                                                  class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ json_encode($section->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</textarea>
                                    </div>

                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition">
                                            Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Theme Settings Card -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Theme & Styling</h3>
                <form action="{{ route('businesses.website.updateTheme', $business) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Palette Theme</label>
                        <select name="theme" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="corporate_clean" {{ $website->theme === 'corporate_clean' ? 'selected' : '' }}>Corporate Clean</option>
                            <option value="warm_artisan" {{ $website->theme === 'warm_artisan' ? 'selected' : '' }}>Warm Artisan</option>
                            <option value="modern_dark" {{ $website->theme === 'modern_dark' ? 'selected' : '' }}>Modern Dark</option>
                            <option value="vibrant_retail" {{ $website->theme === 'vibrant_retail' ? 'selected' : '' }}>Vibrant Retail</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Primary Color</label>
                            <div class="flex items-center space-x-2">
                                <input type="color" name="primary_color" value="{{ $website->primary_color }}" class="w-8 h-8 rounded-lg cursor-pointer border border-slate-300 bg-white">
                                <input type="text" name="primary_color" value="{{ $website->primary_color }}" class="w-20 px-2 py-1 text-xs border border-slate-300 rounded font-mono uppercase">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Typography</label>
                            <select name="font_family" class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="sans" {{ $website->font_family === 'sans' ? 'selected' : '' }}>Sans</option>
                                <option value="serif" {{ $website->font_family === 'serif' ? 'selected' : '' }}>Serif</option>
                                <option value="mono" {{ $website->font_family === 'mono' ? 'selected' : '' }}>Mono</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-4 py-1.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                            Apply Theme
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Panel: Live Responsive Preview (7 Cols) -->
        <div class="lg:col-span-7 sticky top-24">
            <div class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Live Preview Viewport</span>
                    </span>
                    <button onclick="document.getElementById('preview-iframe').contentWindow.location.reload();" class="text-xs text-indigo-600 hover:underline flex items-center space-x-1">
                        <span>↻ Reload Preview</span>
                    </button>
                </div>

                <!-- Responsive Preview Container -->
                <!-- Responsive Preview Container -->
<div class="bg-slate-100 rounded-2xl p-4 min-h-[600px] max-h-[85vh] overflow-auto">
    <div
        :style="viewport === 'desktop'
            ? 'width: 1000px'
            : (viewport === 'tablet'
                ? 'width: 768px'
                : 'width: 375px')"
        class="shrink-0 mx-auto transition-all duration-300 bg-white rounded-xl shadow-lg overflow-hidden border border-slate-300"
    >
        <iframe
            id="preview-iframe"
            src="{{ route('businesses.website.preview', $business) }}"
            class="block w-full h-[750px] border-0"
            title="Website responsive preview"
        ></iframe>
    </div>
</div>
            </div>
        </div>
    </div>

    <!-- Modal: AI Regenerate Individual Section -->
    <div x-show="regenerateModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200" @click.away="regenerateModal = false">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    ✨
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Regenerate Section</h3>
                    <p class="text-xs text-slate-500">Section: <strong x-text="activeSectionType"></strong></p>
                </div>
            </div>

            <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                Provide custom prompt instructions for this section. The AI will strictly honor your verified facts while applying your creative guidance.
            </p>

            <form :action="'{{ url('businesses/' . $business->id . '/website/sections') }}/' + activeSectionId + '/regenerate'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Refinement Instructions (Optional)</label>
                    <textarea name="user_guidance" rows="3" placeholder="e.g. Make the hero headline punchier, emphasize our 24/7 emergency service, or write a more heartfelt origin story..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end space-x-3">
                    <button type="button" @click="regenerateModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm">
                        ⚡ Regenerate Section
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Publish Website -->
    <div x-show="publishModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200" @click.away="publishModal = false">
            <h3 class="text-xl font-bold text-slate-900 mb-2">Publish Website to Live URL</h3>
            <p class="text-xs text-slate-500 mb-6">
                Your website will be published with a unique public URL. Snapshots of all verified sections will be locked for public visitors.
            </p>

            <form action="{{ route('businesses.website.publish', $business) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Custom Public URL Slug</label>
                    <div class="flex items-center">
                        <span class="px-3 py-2.5 bg-slate-100 border border-r-0 border-slate-300 text-xs text-slate-500 rounded-l-xl">
                            {{ url('/sites/') }}/
                        </span>
                        <input type="text" name="slug" value="{{ $website->publication->slug ?? Str::slug($business->name . '-' . $business->city) }}"
                               class="w-full px-3 py-2.5 rounded-r-xl border border-slate-300 text-xs font-mono bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Letters, numbers, and hyphens only.</p>
                </div>

                <div class="pt-4 flex items-center justify-end space-x-3">
                    <button type="button" @click="publishModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition">
                        Confirm & Publish Live 🚀
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
