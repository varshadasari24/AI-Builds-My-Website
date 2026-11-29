@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-6">
    <div class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 inline-flex items-center space-x-1 mb-2">
            <span>&larr; Back to Dashboard</span>
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Create New Business</h1>
        <p class="text-sm text-slate-500 mt-1">Start by entering foundational business information. You'll then attach documents, photos, and links.</p>
    </div>

    @if (session('duplicate_warning'))
        <div class="p-6 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 mb-6 shadow-sm">
            <div class="flex items-start space-x-3">
                <svg class="w-6 h-6 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <h3 class="text-base font-bold">Duplicate Business Name Warning</h3>
                    <p class="text-sm mt-1">{{ session('duplicate_warning')['message'] }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm">
        <form action="{{ route('businesses.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Primary Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                        Business Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required value="{{ old('name') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="e.g. Apex Dental Clinic">
                </div>

                <div>
                    <label for="city" class="block text-xs font-semibold text-slate-700 mb-1">
                        City / Location <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="city" name="city" required value="{{ old('city') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="e.g. Mumbai, New York">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-700 mb-1">Industry / Category</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="e.g. Healthcare, Restaurant, Law Firm, Bakery">
                </div>

                <div>
                    <label for="website_url" class="block text-xs font-semibold text-slate-700 mb-1">Current Website (if any)</label>
                    <input type="url" id="website_url" name="website_url" value="{{ old('website_url') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="https://example.com">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Brief Description / Story</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          placeholder="Tell us what makes your business unique...">{{ old('description') }}</textarea>
            </div>

            <!-- Contact Essentials -->
            <div class="border-t border-slate-100 pt-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Direct Contact Information (Owner Verified)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Official Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               placeholder="+1 (555) 123-4567">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Official Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               placeholder="contact@business.com">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">Physical Street Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="123 High Street, Suite 400">
                </div>
            </div>

            @if (session('duplicate_warning'))
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 flex items-center space-x-3">
                    <input type="checkbox" id="confirm_duplicate" name="confirm_duplicate" value="1" class="rounded border-amber-400 text-indigo-600 focus:ring-indigo-500">
                    <label for="confirm_duplicate" class="text-xs font-bold text-amber-900 cursor-pointer">
                        Yes, I confirm this is a new independent business branch with the same name.
                    </label>
                </div>
            @endif

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-md transition">
                    Create & Continue to Sources &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
