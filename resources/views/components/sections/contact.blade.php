
@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Get in Touch';
    $subtitle = $section['subtitle'] ?? '';
    $phone = $content['phone'] ?? null;
    $email = $content['email'] ?? null;
    $address = $content['address'] ?? null;
    $hours = $content['hours'] ?? null;

    $hasContactDetails = ($phone && $phone !== 'Not provided')
        || ($email && $email !== 'Not provided')
        || ($address && $address !== 'Not provided')
        || ($hours && $hours !== 'Not provided');
@endphp

<section id="contact" class="py-20 lg:py-28 bg-[var(--card-bg)] border-y border-[var(--card-border)]">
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

            <p class="text-base text-[var(--text-muted)] mt-4 leading-7">
                Use the available business contact information below.
            </p>
        </div>

        @if ($hasContactDetails)
            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-5 max-w-4xl mx-auto">
                @if ($phone && $phone !== 'Not provided')
                    <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)]">
                        <div class="text-xs uppercase tracking-wider font-bold text-brand">Phone</div>
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}"
                           class="block mt-3 text-lg font-semibold text-[var(--text-main)] break-words hover:text-brand transition">
                            {{ $phone }}
                        </a>
                    </div>
                @endif

                @if ($email && $email !== 'Not provided')
                    <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)]">
                        <div class="text-xs uppercase tracking-wider font-bold text-brand">Email</div>
                        <a href="mailto:{{ $email }}"
                           class="block mt-3 text-lg font-semibold text-[var(--text-main)] break-all hover:text-brand transition">
                            {{ $email }}
                        </a>
                    </div>
                @endif

                @if ($address && $address !== 'Not provided')
                    <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)]">
                        <div class="text-xs uppercase tracking-wider font-bold text-brand">Address</div>
                        <p class="mt-3 text-base font-medium text-[var(--text-main)] leading-7">
                            {{ $address }}
                        </p>
                    </div>
                @endif

                @if ($hours && $hours !== 'Not provided')
                    <div class="p-6 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)]">
                        <div class="text-xs uppercase tracking-wider font-bold text-brand">Opening Hours</div>
                        <p class="mt-3 text-base font-medium text-[var(--text-main)] leading-7">
                            {{ $hours }}
                        </p>
                    </div>
                @endif
            </div>
        @else
            <div class="mt-10 max-w-2xl mx-auto p-8 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--card-border)] text-center">
                <p class="text-sm text-[var(--text-muted)] leading-7">
                    Contact details have not been added to this website yet.
                </p>
            </div>
        @endif
    </div>
</section>
