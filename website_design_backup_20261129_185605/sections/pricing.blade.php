@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Pricing & Packages';
    $subtitle = $section['subtitle'] ?? 'Transparent Rates';
    $items = $content['items'] ?? [];
@endphp

@if (!empty($items))
<section id="pricing" class="py-16 lg:py-24 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                {{ $title }}
            </h2>
            <p class="text-sm text-[var(--text-muted)] mt-2">Prices directly verified from business documents.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            @foreach ($items as $item)
                <div class="p-8 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] flex flex-col justify-between shadow-sm hover:shadow-md transition">
                    <div>
                        <h3 class="text-lg font-bold text-[var(--text-main)]">{{ $item['title'] ?? 'Package' }}</h3>
                        <div class="mt-4 flex items-baseline">
                            <span class="text-3xl font-extrabold text-[var(--text-main)]">{{ $item['price'] ?? 'Contact' }}</span>
                        </div>

                        @if (!empty($item['features']) && is_array($item['features']))
                            <ul class="mt-6 space-y-3 text-sm text-[var(--text-muted)]">
                                @foreach ($item['features'] as $feature)
                                    <li class="flex items-center space-x-3">
                                        <span class="text-brand font-bold">✓</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-8">
                        <a href="#contact" class="w-full btn-primary block text-center py-2.5 rounded-xl font-semibold text-xs transition">
                            Book / Inquire
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
