@extends('layouts.public')

@section('content')
    @foreach ($sections as $section)
        @php
            $type = $section['section_type'] ?? 'custom';
        @endphp

        @if ($type === 'hero')
            <x-sections.hero :section="$section" />
        @elseif ($type === 'about')
            <x-sections.about :section="$section" />
        @elseif ($type === 'services')
            <x-sections.services :section="$section" />
        @elseif ($type === 'pricing')
            <x-sections.pricing :section="$section" />
        @elseif ($type === 'gallery')
            <x-sections.gallery :section="$section" />
        @elseif ($type === 'testimonials')
            <x-sections.testimonials :section="$section" />
        @elseif ($type === 'contact')
            <x-sections.contact :section="$section" />
        @elseif ($type === 'location')
            <x-sections.location :section="$section" />
        @elseif ($type === 'footer')
            <x-sections.footer :section="$section" />
        @endif
    @endforeach
@endsection
