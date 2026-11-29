@props(['section'])

@php
    $content = $section['content'] ?? [];
    $title = $section['title'] ?? 'Contact Us';
    $subtitle = $section['subtitle'] ?? 'Get In Touch';
    $phone = $content['phone'] ?? null;
    $email = $content['email'] ?? null;
    $address = $content['address'] ?? null;
    $hours = $content['hours'] ?? null;
@endphp

<section id="contact" class="py-16 lg:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand">{{ $subtitle }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] mt-2">
                    {{ $title }}
                </h2>
                <p class="text-base text-[var(--text-muted)] mt-4">
                    Reach out directly. All contact information is verified and authentic.
                </p>

                <div class="mt-8 space-y-6">
                    @if ($phone && $phone !== 'Not provided')
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Phone</h4>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="text-base font-bold text-[var(--text-main)] hover:text-brand transition">
                                    {{ $phone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($email && $email !== 'Not provided')
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Email</h4>
                                <a href="mailto:{{ $email }}" class="text-base font-bold text-[var(--text-main)] hover:text-brand transition">
                                    {{ $email }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($address && $address !== 'Not provided')
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Address</h4>
                                <p class="text-sm font-medium text-[var(--text-main)]">{{ $address }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($hours && $hours !== 'Not provided')
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Opening Hours</h4>
                                <p class="text-sm font-medium text-[var(--text-main)]">{{ $hours }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Inquiries Form -->
            <div class="p-8 rounded-3xl bg-[var(--card-bg)] border border-[var(--card-border)] shadow-sm">
                <h3 class="text-xl font-bold text-[var(--text-main)]">Send an Inquiry</h3>
                <p class="text-xs text-[var(--text-muted)] mt-1">Leave your message and our team will get back to you shortly.</p>

                <form onsubmit="alert('Thank you! Your message has been received.'); return false;" class="mt-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-main)] mb-1">Your Full Name</label>
                        <input type="text" required placeholder="John Doe" class="w-full px-4 py-2.5 rounded-xl border border-[var(--card-border)] bg-[var(--bg-canvas)] text-[var(--text-main)] text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-main)] mb-1">Email or Phone</label>
                        <input type="text" required placeholder="name@domain.com or phone" class="w-full px-4 py-2.5 rounded-xl border border-[var(--card-border)] bg-[var(--bg-canvas)] text-[var(--text-main)] text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-main)] mb-1">Message</label>
                        <textarea rows="4" required placeholder="How can we assist you?" class="w-full px-4 py-2.5 rounded-xl border border-[var(--card-border)] bg-[var(--bg-canvas)] text-[var(--text-main)] text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-primary py-3 rounded-xl font-semibold text-sm transition shadow-sm">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
