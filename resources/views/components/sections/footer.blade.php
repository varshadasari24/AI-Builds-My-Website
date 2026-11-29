@props(['section'])

@php
    $content = $section['content'] ?? [];
    $copyright = $content['copyright'] ?? ('© ' . date('Y') . ' All rights reserved.');
    $links = $content['links'] ?? [];
@endphp

<footer class="py-12 border-t border-[var(--card-border)] bg-[var(--bg-canvas)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <p class="text-xs text-[var(--text-muted)]">
            {{ $copyright }}
        </p>

        @if (!empty($links))
            <div class="flex items-center space-x-6 text-xs font-semibold text-[var(--text-muted)]">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] ?? '#' }}" class="hover:text-[var(--text-main)] transition">
                        {{ $link['label'] ?? 'Link' }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</footer>
