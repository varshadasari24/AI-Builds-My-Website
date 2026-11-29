@props(['section'])

@php
    $content = $section['content'] ?? [];
    $headline = $content['headline'] ?? $section['title'] ?? 'Get in Touch';
    $description = $content['description'] ?? $section['subtitle'] ?? '';
    $buttonText = $content['button_text'] ?? 'Contact Us';
@endphp

<section id="cta" class="py-16 lg:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-brand px-6 py-14 sm:px-12 text-center shadow-xl">
            <div class="absolute inset-0 opacity-10"
                 style="background-image: radial-gradient(circle at 20% 20%, white 0, transparent 35%), radial-gradient(circle at 80% 80%, white 0, transparent 35%);">
            </div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">
                    {{ $headline }}
                </h2>

                @if ($description)
                    <p class="mt-4 text-white/85 leading-relaxed">
                        {{ $description }}
                    </p>
                @endif

                <a href="#contact"
                   class="inline-flex mt-8 rounded-full bg-white px-8 py-3.5 text-sm font-bold text-slate-900 shadow-sm hover:bg-slate-100 transition">
                    {{ $buttonText }}
                </a>
            </div>
        </div>
    </div>
</section>
