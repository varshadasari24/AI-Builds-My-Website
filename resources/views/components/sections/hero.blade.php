@props(['section'])

@php
    $content = $section['content'] ?? [];
    $headline = $content['headline'] ?? $section['title'] ?? 'Welcome';
    $subheadline = $content['subheadline'] ?? $section['subtitle'] ?? '';
    $badge = $content['badge'] ?? null;
    $ctaText = $content['cta_text'] ?? 'Contact Us';
    $ctaLink = $content['cta_link'] ?? '#contact';
@endphp

<section id="hero" class="py-20 lg:py-32 relative overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        @if ($badge)
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full text-xs font-semibold bg-brand-soft text-brand mb-6 border border-brand/20">
                <span>{{ $badge }}</span>
            </div>
        @endif

        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-[var(--text-main)] max-w-4xl mx-auto leading-tight">
            {{ $headline }}
        </h1>

        @if ($subheadline)
            <p class="mt-6 text-lg sm:text-xl text-[var(--text-muted)] max-w-2xl mx-auto leading-relaxed">
                {{ $subheadline }}
            </p>
        @endif

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ $ctaLink }}" class="w-full sm:w-auto btn-primary px-8 py-3.5 rounded-full font-semibold text-sm shadow-md transition transform hover:-translate-y-0.5">
                {{ $ctaText }}
            </a>
            <a href="#about" class="w-full sm:w-auto px-8 py-3.5 rounded-full font-semibold text-sm border border-[var(--card-border)] bg-[var(--card-bg)] text-[var(--text-main)] hover:border-slate-400 transition">
                Learn More
            </a>
        </div>
    </div>
</section>
