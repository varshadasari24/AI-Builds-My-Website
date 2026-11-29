
@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Pricing';
    $subtitle = $section['subtitle'] ?? '';
    $items = $content['items'] ?? [];
    $items = is_array($items) ? $items : [];
    $items = array_values(array_filter($items, fn ($item) => is_array($item)));
@endphp

@if (count($items))
    <section id="pricing" class="py-20 lg:py-28 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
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

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($items as $item)
                    <article class="p-8 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] shadow-sm hover:shadow-lg transition flex flex-col">
                        <h3 class="text-xl font-bold text-[var(--text-main)]">
                            {{ $item['title'] ?? 'Item' }}
                        </h3>

                        @if (!empty($item['price']))
                            <div class="mt-5 text-3xl font-extrabold text-brand">
                                {{ $item['price'] }}
                            </div>
                        @endif

                        @if (!empty($item['features']) && is_array($item['features']))
                            <ul class="mt-6 space-y-3 text-sm text-[var(--text-muted)] flex-1">
                                @foreach ($item['features'] as $feature)
                                    @if (is_string($feature) && trim($feature) !== '')
                                        <li class="flex items-start gap-3">
                                            <span class="text-brand font-bold" aria-hidden="true">✓</span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif

                        <a href="#contact" class="mt-8 block text-center btn-primary py-3 rounded-xl font-semibold text-sm transition">
                            Enquire
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
