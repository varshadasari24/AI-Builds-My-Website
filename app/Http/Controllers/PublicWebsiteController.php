<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class PublicWebsiteController extends Controller
{
    public function show(string $slug)
    {
        $publication = Publication::where('slug', $slug)
            ->where('is_active', true)
            ->with(['website.business'])
            ->first();

        if (!$publication) {
            abort(404, 'This business website is not available or has been unpublished.');
        }

        // Increment view count
        $publication->increment('view_count');

        $snapshot = $publication->snapshot_data ?? [];
        $business = $publication->website->business;
        $sections = $snapshot['sections'] ?? [];
        $theme = $snapshot['theme'] ?? $publication->website->theme ?? 'corporate_clean';
        $primaryColor = $snapshot['primary_color'] ?? $publication->website->primary_color ?? '#2563eb';
        $fontFamily = $snapshot['font_family'] ?? $publication->website->font_family ?? 'sans';

        return view('websites.public_show', compact(
            'publication',
            'business',
            'sections',
            'theme',
            'primaryColor',
            'fontFamily'
        ));
    }
}
