@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Customer Reviews';
    $subtitle = $section['subtitle'] ?? 'Verified Feedback';
    $reviews = $content['reviews'] ?? [];
@endphp

@if (!empty($reviews))
<section id="testimonials" class="py-16 lg:py-24 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                {{ $title }}
            </h2>
            <p class="text-sm text-[var(--text-muted)] mt-2">Authentic testimonials verified from real customer interactions.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($reviews as $review)
                <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex text-amber-400 text-xs mb-3">
                            ★★★★★
                        </div>
                        <p class="text-sm text-[var(--text-main)] italic">
                            "{{ $review['quote'] ?? '' }}"
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[var(--card-border)] text-xs font-semibold text-[var(--text-muted)]">
                        — {{ $review['author'] ?? 'Verified Customer' }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
