@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Photo Showcase';
    $subtitle = $section['subtitle'] ?? 'Our Premises & Craft';
    $images = $content['images'] ?? [];
@endphp

@if (!empty($images))
<section id="gallery" class="py-16 lg:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                {{ $title }}
            </h2>
        </div>

        <div class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($images as $img)
                <div class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-100 border border-[var(--card-border)]">
                    <img src="{{ $img['url'] ?? '' }}" alt="{{ $img['caption'] ?? 'Business Photo' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @if (!empty($img['caption']))
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition p-4 flex items-end">
                            <span class="text-white text-xs font-medium">{{ $img['caption'] }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
