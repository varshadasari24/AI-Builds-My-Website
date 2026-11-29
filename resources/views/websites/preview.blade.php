@extends('layouts.public', [
    'business' => $business,
    'theme' => $website->theme,
    'primaryColor' => $website->primary_color,
    'fontFamily' => $website->font_family
])

@section('content')
    @foreach ($website->sections as $section)
        @php
            $type = $section->section_type;
            $secArray = [
                'section_type' => $section->section_type,
                'title' => $section->title,
                'subtitle' => $section->subtitle,
                'content' => $section->content,
            ];
        @endphp

        @if ($type === 'hero')
            <x-sections.hero :section="$secArray" />
        @elseif ($type === 'about')
            <x-sections.about :section="$secArray" />
        @elseif ($type === 'services')
            <x-sections.services :section="$secArray" />
        @elseif ($type === 'pricing')
            <x-sections.pricing :section="$secArray" />
        @elseif ($type === 'gallery')
            <x-sections.gallery :section="$secArray" />
        @elseif ($type === 'testimonials')
            <x-sections.testimonials :section="$secArray" />
        @elseif ($type === 'contact')
            <x-sections.contact :section="$secArray" />
        @elseif ($type === 'location')
            <x-sections.location :section="$secArray" />
        @elseif ($type === 'footer')
            <x-sections.footer :section="$secArray" />
                    @elseif ($type === 'highlights')
            <x-sections.highlights :section="$secArray" />
        @elseif ($type === 'faq')
            <x-sections.faq :section="$secArray" />
        @elseif ($type === 'cta')
            <x-sections.cta :section="$secArray" />
        @endif
    @endforeach
@endsection
