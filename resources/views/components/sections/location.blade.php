@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Our Location';
    $subtitle = $section['subtitle'] ?? 'Find Us';
    $city = trim((string) ($content['city'] ?? ''));
    $address = trim((string) ($content['address'] ?? ''));
    $mapQuery = trim($address !== '' ? $address : $city);
    $embedQuery = urlencode($mapQuery);
@endphp

@if ($mapQuery !== '')
<section id="location" class="py-16 lg:py-24 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">
                {{ $subtitle }}
            </span>

            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                {{ $title }}
            </h2>

            <p class="text-sm text-[var(--text-muted)] mt-3">
                {{ $address !== '' ? $address : $city }}
            </p>
        </div>

        <div class="mt-10 rounded-3xl overflow-hidden border border-[var(--card-border)] shadow-sm aspect-video max-w-4xl mx-auto bg-slate-100">
            <iframe
                width="100%"
                height="100%"
                frameborder="0"
                style="border:0"
                src="https://maps.google.com/maps?q={{ $embedQuery }}&t=&z=14&ie=UTF8&iwloc=&output=embed"
                allowfullscreen
                loading="lazy"
                title="Business location map">
            </iframe>
        </div>
    </div>
</section>
@endif