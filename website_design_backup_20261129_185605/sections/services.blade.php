@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Our Services';
    $subtitle = $section['subtitle'] ?? 'What We Deliver';
    $items = $content['items'] ?? [];
@endphp

<section id="services" class="py-16 lg:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                {{ $title }}
            </h2>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($items as $item)
                <div class="p-8 rounded-2xl bg-[var(--card-bg)] border border-[var(--card-border)] hover:border-slate-400/50 transition shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center mb-6">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-[var(--text-main)]">{{ $item['name'] ?? 'Service' }}</h3>
                        <p class="text-sm text-[var(--text-muted)] mt-2 leading-relaxed">
                            {{ $item['description'] ?? 'Verified service capability provided by our business.' }}
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[var(--card-border)]">
                        <a href="#contact" class="text-xs font-semibold text-brand hover:underline inline-flex items-center space-x-1">
                            <span>Request Details</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-sm text-[var(--text-muted)]">
                    No specific services listed yet.
                </div>
            @endforelse
        </div>
    </div>
</section>
