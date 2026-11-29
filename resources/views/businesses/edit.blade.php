@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-6">
    <div class="mb-8">
        <a href="{{ route('businesses.show', $business) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 inline-flex items-center space-x-1 mb-2">
            <span>&larr; Back to {{ $business->name }}</span>
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Business Details</h1>
        <p class="text-sm text-slate-500 mt-1">Update core identifying information for this business profile.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm">
        <form action="{{ route('businesses.update', $business) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                        Business Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required value="{{ old('name', $business->name) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="city" class="block text-xs font-semibold text-slate-700 mb-1">
                        City / Location <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="city" name="city" required value="{{ old('city', $business->city) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-700 mb-1">Industry / Category</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $business->category) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="website_url" class="block text-xs font-semibold text-slate-700 mb-1">Current Website (if any)</label>
                    <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $business->website_url) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Brief Description / Story</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $business->description) }}</textarea>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Direct Contact Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $business->phone) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $business->email) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">Street Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $business->address) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('businesses.show', $business) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
