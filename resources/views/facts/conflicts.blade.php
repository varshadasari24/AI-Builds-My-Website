@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 space-y-8">
    <!-- Header -->
    <div>
        <a href="{{ route('businesses.facts.index', $business) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 inline-flex items-center space-x-1 mb-2">
            <span>&larr; Back to Facts Review</span>
        </a>
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                ⚠️
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Resolve Conflicting Business Facts</h1>
                <p class="text-sm text-slate-500 mt-0.5">Different sources contained conflicting details. Select the verified truth or provide the correct value.</p>
            </div>
        </div>
    </div>

    @if ($conflictingFacts->isEmpty())
        <div class="p-12 text-center rounded-3xl bg-white border border-slate-200 shadow-sm">
            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                ✓
            </div>
            <h3 class="text-lg font-bold text-slate-900">No Conflicting Facts</h3>
            <p class="text-xs text-slate-500 mt-1">All extracted business facts are in agreement or have already been confirmed by you.</p>
            <div class="mt-6">
                <a href="{{ route('businesses.website.generateView', $business) }}" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm transition">
                    Proceed to Website Generation &rarr;
                </a>
            </div>
        </div>
    @else
        <div class="space-y-8">
            @foreach ($conflictingFacts as $groupId => $facts)
                @php
                    $first = $facts->first();
                    $factName = ucwords(str_replace('_', ' ', $first->fact_name));
                @endphp

                <div class="bg-white rounded-3xl border border-amber-200 shadow-sm p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Discrepancy Group</span>
                            <h3 class="text-xl font-bold text-slate-900 mt-1">Conflicting {{ $factName }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            {{ $facts->count() }} Competing Sources
                        </span>
                    </div>

                    <p class="text-xs text-slate-500">
                        Our engine detected contradictory values across your uploaded materials. The AI will strictly refuse to guess. Please choose the correct value:
                    </p>

                    <!-- Comparison Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($facts as $fact)
                            <div class="p-6 rounded-2xl border-2 border-slate-200 hover:border-indigo-400 bg-slate-50/50 flex flex-col justify-between transition">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold text-indigo-600 uppercase">
                                            Source Attribution
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-400">
                                            {{ $fact->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <h4 class="text-xs font-semibold text-slate-600 mb-3">
                                        {{ $fact->source_reference ?: 'Extracted Source' }}
                                    </h4>

                                    <div class="p-4 rounded-xl bg-white border border-slate-200 font-mono text-base font-bold text-slate-900 break-words">
                                        {{ $fact->fact_value }}
                                    </div>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-200">
                                    <form action="{{ route('businesses.facts.resolveConflict', $business) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="conflict_group_id" value="{{ $groupId }}">
                                        <input type="hidden" name="resolution_type" value="select">
                                        <input type="hidden" name="selected_fact_id" value="{{ $fact->id }}">

                                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                                            ✓ Confirm This Value as Truth
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Custom Override Form -->
                    <div class="pt-4 border-t border-slate-100" x-data="{ openCustom: false }">
                        <button @click="openCustom = !openCustom" type="button" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center space-x-1">
                            <span>Neither value is correct? Provide a manual correction</span>
                            <span x-text="openCustom ? '▲' : '▼'"></span>
                        </button>

                        <div x-show="openCustom" class="mt-4 p-6 rounded-2xl bg-slate-50 border border-slate-200 space-y-4" style="display: none;">
                            <form action="{{ route('businesses.facts.resolveConflict', $business) }}" method="POST">
                                @csrf
                                <input type="hidden" name="conflict_group_id" value="{{ $groupId }}">
                                <input type="hidden" name="resolution_type" value="custom">
                                <input type="hidden" name="fact_name" value="{{ $first->fact_name }}">
                                <input type="hidden" name="category" value="{{ $first->category }}">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Enter Confirmed True Value</label>
                                    <input type="text" name="custom_value" required placeholder="Type the accurate {{ strtolower($factName) }} here..."
                                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                                </div>

                                <div class="flex justify-end mt-3">
                                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition">
                                        Save Custom Verified Value
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
