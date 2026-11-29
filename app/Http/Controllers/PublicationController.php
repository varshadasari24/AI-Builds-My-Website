<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Publication;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $businessIds = $user->businesses()->pluck('id');

        $publications = Publication::whereHas('website', function ($q) use ($businessIds) {
            $q->whereIn('business_id', $businessIds);
        })->with('website.business')->latest()->get();

        return view('websites.published', compact('publications'));
    }

    public function publish(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $website = $business->website()->with('visibleSections')->firstOrFail();

        $defaultSlug = Str::slug($business->name . '-' . $business->city);

        $validated = $request->validate([
            'slug' => ['nullable', 'string', 'alpha_dash', 'max:100'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : $defaultSlug;

        // Ensure slug uniqueness across publications (excluding existing publication for this website)
        $existingPub = $website->publication;
        $uniqueSlug = $slug;
        $counter = 1;
        while (Publication::where('slug', $uniqueSlug)
            ->when($existingPub, fn($q) => $q->where('id', '!=', $existingPub->id))
            ->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        // Snapshot current sections and theme settings for immutable published state
        $snapshot = [
            'theme' => $website->theme,
            'primary_color' => $website->primary_color,
            'font_family' => $website->font_family,
            'business' => [
                'name' => $business->name,
                'city' => $business->city,
                'category' => $business->category,
                'description' => $business->description,
            ],
            'sections' => $website->visibleSections->map(function ($section) {
                return [
                    'section_type' => $section->section_type,
                    'order_index' => $section->order_index,
                    'title' => $section->title,
                    'subtitle' => $section->subtitle,
                    'content' => $section->content,
                ];
            })->all(),
        ];

        $publication = Publication::updateOrCreate(
            ['website_id' => $website->id],
            [
                'slug' => $uniqueSlug,
                'published_at' => now(),
                'is_active' => true,
                'snapshot_data' => $snapshot,
            ]
        );

        $website->update(['status' => 'published']);
        $business->update(['status' => 'published']);

        return redirect()->route('businesses.website.editor', $business)
            ->with('success', "Website published successfully! Live at: " . route('public.website.show', $publication->slug));
    }

    public function unpublish(Business $business)
    {
        $this->authorizeOwner($business);

        $website = $business->website()->with('publication')->firstOrFail();
        if ($website->publication) {
            $website->publication->update(['is_active' => false]);
            $website->update(['status' => 'generated']);
            $business->update(['status' => 'generated']);
        }

        return back()->with('success', 'Website has been unpublished. It is no longer accessible publicly.');
    }

    protected function authorizeOwner(Business $business): void
    {
        if ($business->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
