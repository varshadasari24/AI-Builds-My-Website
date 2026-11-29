
@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'About';
    $subtitle = $section['subtitle'] ?? '';
    $story = $content['story'] ?? '';
    $highlights = $content['highlights'] ?? [];
    $values = $content['values'] ?? [];
@endphp

<section id="about" class="py-20 lg:py-28 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div>
                @if ($subtitle)
                    <span class="inline-flex text-xs font-bold uppercase tracking-[0.18em] text-brand">
                        {{ $subtitle }}
                    </span>
                @endif

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-[var(--text-main)] mt-3 leading-tight">
                    {{ $title }}
                </h2>

                @if ($story)
                    <div class="mt-6 text-base sm:text-lg text-[var(--text-muted)] leading-8">
                        {{ $story }}
                    </div>
                @endif

                @if (!empty($highlights))
                    <div class="mt-8 space-y-4">
                        @foreach ($highlights as $highlight)
                            @if (is_string($highlight) && trim($highlight) !== '')
                                <div class="flex items-start gap-3 text-sm sm:text-base font-medium text-[var(--text-main)]">
                                    <span class="w-6 h-6 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0 text-xs font-bold" aria-hidden="true">
                                        ✓
                                    </span>
                                    <span>{{ $highlight }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            @if (!empty($values))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($values as $index => $value)
                        @if (is_string($value) && trim($value) !== '')
                            <div class="min-h-36 p-6 sm:p-7 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] shadow-sm">
                                <span class="text-xs font-bold text-brand">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="text-lg font-bold text-[var(--text-main)] mt-4">
                                    {{ $value }}
                                </h3>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
