@props(['section'])

@php
    $content = $section['content'] ?? [];
    $items = $content['items'] ?? [];
    $items = is_array($items) ? array_filter($items, function ($item) {
        return is_array($item)
            && !empty($item['label'])
            && isset($item['value'])
            && trim((string) $item['value']) !== '';
    }) : [];
@endphp

@if (count($items) > 0)
<section id="highlights" class="py-16 lg:py-24 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">
                {{ $section['subtitle'] ?? 'At a glance' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-2">
                {{ $section['title'] ?? 'Business Highlights' }}
            </h2>
        </div>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($items as $item)
                <div class="rounded-2xl border border-[var(--card-border)] bg-[var(--bg-canvas)] p-6 shadow-sm">
                    <div class="w-10 h-1 rounded-full bg-brand mb-5"></div>
                    <h3 class="text-lg font-bold">{{ $item['label'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--text-muted)]">
                        {{ $item['value'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif