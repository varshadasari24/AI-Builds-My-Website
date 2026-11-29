
@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Services';
    $subtitle = $section['subtitle'] ?? '';
    $items = $content['items'] ?? [];
    $items = is_array($items) ? $items : [];
    $items = array_values(array_filter($items, function ($item) {
        return is_array($item)
            && !empty(trim((string) ($item['name'] ?? '')));
    }));
@endphp

@if (count($items))
    <section id="services" class="py-20 lg:py-28">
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

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($items as $index => $item)
                    <article class="group p-7 sm:p-8 rounded-2xl bg-[var(--card-bg)] border border-[var(--card-border)] hover:-translate-y-1 hover:shadow-xl transition duration-300">
                        <div class="w-12 h-12 rounded-2xl bg-brand-soft text-brand flex items-center justify-center text-lg font-bold">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <h3 class="text-xl font-bold text-[var(--text-main)] mt-6">
                            {{ $item['name'] }}
                        </h3>

                        @if (!empty($item['description']))
                            <p class="text-sm text-[var(--text-muted)] mt-3 leading-7">
                                {{ $item['description'] }}
                            </p>
                        @endif

                        <div class="mt-6 h-1 w-10 rounded-full bg-brand group-hover:w-16 transition-all duration-300"></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
