@extends('layouts.app')

@section('content')
<div class="space-y-8" x-data="{ showAddModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-800">Businesses</a>
                <span>/</span>
                <a href="{{ route('businesses.show', $business) }}" class="hover:text-slate-800">{{ $business->name }}</a>
                <span>/</span>
                <span class="text-slate-900">Facts</span>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Extracted Business Facts</h1>
            <p class="text-sm text-slate-500 mt-0.5">Golden Rule: The website will only be built on verified, confirmed facts.</p>
        </div>

        <div class="flex items-center space-x-3">
            <button @click="showAddModal = true" class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-300 hover:bg-slate-50 text-slate-700 transition">
                + Add Custom Fact
            </button>

            @if ($counts['conflicting'] > 0)
                <a href="{{ route('businesses.facts.conflicts', $business) }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white shadow-sm transition inline-flex items-center space-x-1">
                    <span>⚠️ Resolve {{ $counts['conflicting'] }} Conflict(s)</span>
                </a>
            @endif

            <a href="{{ route('businesses.website.generateView', $business) }}" class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
                Website Generator &rarr;
            </a>
        </div>
    </div>

    <!-- Status Tabs Filter -->
    <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-4">
        <a href="{{ route('businesses.facts.index', ['business' => $business, 'status' => 'all']) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $status === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition">
            All ({{ $counts['all'] }})
        </a>
        <a href="{{ route('businesses.facts.index', ['business' => $business, 'status' => 'verified']) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $status === 'verified' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} transition">
            ✓ Verified ({{ $counts['verified'] }})
        </a>
        <a href="{{ route('businesses.facts.index', ['business' => $business, 'status' => 'conflicting']) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $status === 'conflicting' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }} transition">
            ⚠️ Conflicting ({{ $counts['conflicting'] }})
        </a>
        <a href="{{ route('businesses.facts.index', ['business' => $business, 'status' => 'unverified']) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $status === 'unverified' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition">
            Unverified ({{ $counts['unverified'] }})
        </a>
        <a href="{{ route('businesses.facts.index', ['business' => $business, 'status' => 'requires_user_confirmation']) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $status === 'requires_user_confirmation' ? 'bg-violet-600 text-white' : 'bg-violet-50 text-violet-700 hover:bg-violet-100' }} transition">
            Needs Confirmation ({{ $counts['requires_user_confirmation'] }})
        </a>
    </div>

    <!-- Facts Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        @if ($facts->isEmpty())
            <div class="p-12 text-center text-sm text-slate-500">
                No facts found for the selected filter.
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($facts as $fact)
                    <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-slate-50/50 transition">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">
                                    {{ $fact->category }}
                                </span>
                                <h4 class="text-sm font-bold text-slate-900">
                                    {{ ucwords(str_replace('_', ' ', $fact->fact_name)) }}
                                </h4>

                                <!-- Verification Status Badge -->
                                @if ($fact->isVerified())
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Verified
                                    </span>
                                @elseif ($fact->isConflicting())
                                    <a href="{{ route('businesses.facts.conflicts', $business) }}" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-300 hover:bg-amber-100">
                                        ⚠️ Conflicting
                                    </a>
                                @elseif ($fact->requiresConfirmation())
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-violet-50 text-violet-700 border border-violet-200">
                                        Needs Confirmation
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                        Unverified
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm font-medium text-slate-800 break-words">
                                {{ $fact->fact_value }}
                            </p>

                            <div class="text-xs text-slate-400 flex items-center space-x-2">
                                <span>Source: <strong class="text-slate-600">{{ $fact->source_reference ?: 'Direct Input' }}</strong></span>
                                @if ($fact->confidence_score)
                                    <span>• Confidence: {{ round($fact->confidence_score * 100) }}%</span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center space-x-2 shrink-0">
                            @if (!$fact->isVerified())
                                <form action="{{ route('businesses.facts.verify', [$business, $fact]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition shadow-sm">
                                        Verify Fact
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('businesses.facts.destroy', [$business, $fact]) }}" method="POST" onsubmit="return confirm('Delete this fact?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $facts->links() }}
            </div>
        @endif
    </div>

    <!-- Modal: Add Custom Fact -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200" @click.away="showAddModal = false">
            <h3 class="text-xl font-bold text-slate-900 mb-4">Add Custom Verified Fact</h3>
            <form action="{{ route('businesses.facts.store', $business) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Category</label>
                    <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="general">General</option>
                        <option value="contact">Contact</option>
                        <option value="location">Location</option>
                        <option value="hours">Hours</option>
                        <option value="service">Service</option>
                        <option value="pricing">Pricing</option>
                        <option value="review">Review / Testimonial</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Fact Name</label>
                    <input type="text" name="fact_name" required placeholder="e.g. phone, specialty, warranty"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Fact Value</label>
                    <textarea name="fact_value" rows="3" required placeholder="Exact verified value..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Source Reference (Optional)</label>
                    <input type="text" name="source_reference" placeholder="e.g. Direct Owner Confirmation"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="pt-4 flex items-center justify-end space-x-3">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-sm">
                        Save & Verify Fact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
