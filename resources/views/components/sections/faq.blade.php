@props(['section'])

@php
    $content = $section['content'] ?? [];
    $items = $content['items'] ?? [];
    $items = is_array($items) ? array_filter($items, function ($item) {
        return is_array($item)
            && !empty($item['question'])
            && !empty($item['answer']);
    }) : [];
@endphp

@if (count($items) > 0)
<section id="faq" class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">
                {{ $section['subtitle'] ?? 'Helpful information' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-2">
                {{ $section['title'] ?? 'Frequently Asked Questions' }}
            </h2>
        </div>

        <div class="space-y-4">
            @foreach ($items as $item)
                <details class="group rounded-2xl border border-[var(--card-border)] bg-[var(--card-bg)] p-5">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-semibold">
                        <span>{{ $item['question'] }}</span>
                        <span class="text-brand text-xl group-open:rotate-45 transition-transform">+</span>
                    </summary>

                    <p class="mt-4 text-sm leading-relaxed text-[var(--text-muted)]">
                        {{ $item['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif