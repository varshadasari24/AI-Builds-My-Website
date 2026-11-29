
@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Customer Feedback';
    $subtitle = $section['subtitle'] ?? '';
    $reviews = $content['reviews'] ?? [];
    $reviews = is_array($reviews) ? $reviews : [];
    $reviews = array_values(array_filter($reviews, function ($review) {
        return is_array($review)
            && !empty(trim((string) ($review['quote'] ?? '')));
    }));
@endphp

@if (count($reviews))
    <section id="testimonials" class="py-20 lg:py-28">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                @if ($subtitle)
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">
                        {{ $subtitle }}
                    </span>
                @endif

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-[var(--text-main)] mt-3">
                    {{ $title }}
                </h2>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($reviews as $review)
                    <article class="p-7 rounded-2xl bg-[var(--card-bg)] border border-[var(--card-border)] shadow-sm">
                        <div class="text-4xl leading-none text-brand font-serif" aria-hidden="true">“</div>

                        <blockquote class="mt-3 text-base text-[var(--text-main)] leading-7">
                            {{ $review['quote'] }}
                        </blockquote>

                        @if (!empty($review['author']))
                            <div class="mt-6 pt-4 border-t border-[var(--card-border)] text-sm font-semibold text-[var(--text-muted)]">
                                {{ $review['author'] }}
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
