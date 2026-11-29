@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'About Us';
    $subtitle = $section['subtitle'] ?? 'Our Commitment';
    $story = $content['story'] ?? '';
    $highlights = $content['highlights'] ?? [];
    $values = $content['values'] ?? [];
@endphp

<section id="about" class="py-16 lg:py-24 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                    {{ $title }}
                </h2>

                <div class="mt-6 text-base text-[var(--text-muted)] space-y-4 leading-relaxed">
                    <p>{{ $story }}</p>
                </div>

                @if (!empty($highlights))
                    <div class="mt-8 space-y-3">
                        @foreach ($highlights as $highlight)
                            <div class="flex items-center space-x-3 text-sm font-medium text-[var(--text-main)]">
                                <span class="w-5 h-5 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0 text-xs font-bold">✓</span>
                                <span>{{ $highlight }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (!empty($values))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($values as $index => $value)
                        <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] shadow-sm">
                            <span class="text-xs font-bold text-brand">0{{ $index + 1 }}</span>
                            <h3 class="text-base font-bold text-[var(--text-main)] mt-2">{{ $value }}</h3>
                            <p class="text-xs text-[var(--text-muted)] mt-1">Grounded in proven, authentic business practices.</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
