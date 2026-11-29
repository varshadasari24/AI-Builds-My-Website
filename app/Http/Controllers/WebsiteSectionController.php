<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\WebsiteSection;
use App\Services\GeminiService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebsiteSectionController extends Controller
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function update(Request $request, Business $business, WebsiteSection $section)
    {
        $this->authorizeOwner($business, $section);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'content_json' => ['required', 'string'],
        ]);

        $decodedContent = json_decode($validated['content_json'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Invalid JSON content format.');
        }

        $section->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'content' => $decodedContent,
        ]);

        return back()->with('success', "Section '{$section->section_type}' updated successfully.");
    }

    public function toggleVisibility(Business $business, WebsiteSection $section)
    {
        $this->authorizeOwner($business, $section);

        $section->update([
            'is_visible' => !$section->is_visible,
        ]);

        $status = $section->is_visible ? 'visible' : 'hidden';
        return back()->with('success', "Section '{$section->section_type}' is now {$status}.");
    }

    public function reorder(Request $request, Business $business)
    {
        if ($business->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'section_ids' => ['required', 'array'],
            'section_ids.*' => ['integer'],
        ]);

        $website = $business->website;
        if (!$website) {
            abort(404);
        }

        foreach ($validated['section_ids'] as $order => $sectionId) {
            $website->sections()->where('id', $sectionId)->update(['order_index' => $order + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function regenerate(Request $request, Business $business, WebsiteSection $section)
    {
        $this->authorizeOwner($business, $section);

        $validated = $request->validate([
            'user_guidance' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $verifiedFacts = $business->verifiedFacts;
            $result = $this->geminiService->regenerateSection(
                $section,
                $business,
                $verifiedFacts,
                $validated['user_guidance'] ?? null
            );

            $section->update([
                'title' => $result['title'] ?? $section->title,
                'subtitle' => $result['subtitle'] ?? $section->subtitle,
                'content' => $result['content'],
                'regeneration_prompt' => $validated['user_guidance'] ?? null,
            ]);

            return back()->with('success', "Section '{$section->section_type}' regenerated successfully.");
        } catch (Exception $e) {
            return back()->with('error', 'Section regeneration failed: ' . $e->getMessage());
        }
    }

    protected function authorizeOwner(Business $business, WebsiteSection $section): void
    {
        if ($business->user_id !== Auth::id() || $section->website->business_id !== $business->id) {
            abort(403);
        }
    }
}
