<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Source;
use App\Services\SourceExtractionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SourceController extends Controller
{
    protected SourceExtractionService $extractionService;

    public function __construct(SourceExtractionService $extractionService)
    {
        $this->extractionService = $extractionService;
    }

    public function index(Business $business)
    {
        $this->authorizeOwner($business);
        $sources = $business->sources()->latest()->get();

        return view('sources.index', compact('business', 'sources'));
    }

    public function uploadFiles(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpeg,jpg,png,webp', 'max:10240'], // 10MB limit
        ]);

        $createdSources = [];

        foreach ($request->file('files') as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $type = ($extension === 'pdf') ? 'pdf' : 'image';
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            $path = $file->store("sources/{$business->id}", 'public');

            $source = Source::create([
                'business_id' => $business->id,
                'type' => $type,
                'path_or_url' => $path,
                'original_filename' => $originalName,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'extraction_status' => 'pending',
            ]);

            // Immediately process source
            $this->extractionService->process($source);
            $createdSources[] = $source;
        }

        $business->update(['status' => 'extracting']);

        return redirect()->route('businesses.sources.index', $business)
            ->with('success', count($createdSources) . ' file(s) uploaded and processed for fact extraction.');
    }

    public function addUrl(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $validated = $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'url_type' => ['required', 'in:website_url,social_url,google_business_url'],
        ]);

        $source = Source::create([
            'business_id' => $business->id,
            'type' => $validated['url_type'],
            'path_or_url' => $validated['url'],
            'original_filename' => parse_url($validated['url'], PHP_URL_HOST),
            'extraction_status' => 'pending',
        ]);

        $this->extractionService->process($source);

        $business->update(['status' => 'extracting']);

        return redirect()->route('businesses.sources.index', $business)
            ->with('success', 'URL source added and analyzed for business facts.');
    }

    public function addManualText(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $validated = $request->validate([
            'manual_text' => ['required', 'string', 'min:10', 'max:10000'],
            'label' => ['nullable', 'string', 'max:100'],
        ]);

        $source = Source::create([
            'business_id' => $business->id,
            'type' => 'manual',
            'path_or_url' => 'Manual Text Input',
            'original_filename' => $validated['label'] ?: 'Owner Notes & Price List',
            'extracted_text' => $validated['manual_text'],
            'extraction_status' => 'pending',
        ]);

        $this->extractionService->process($source);

        return redirect()->route('businesses.sources.index', $business)
            ->with('success', 'Notes and text facts added and processed.');
    }

    public function reprocess(Business $business, Source $source)
    {
        $this->authorizeOwner($business);
        if ($source->business_id !== $business->id) {
            abort(404);
        }

        $this->extractionService->process($source);

        return back()->with('success', 'Source re-extraction finished.');
    }

    public function destroy(Business $business, Source $source)
    {
        $this->authorizeOwner($business);
        if ($source->business_id !== $business->id) {
            abort(404);
        }

        if (in_array($source->type, ['pdf', 'image']) && Storage::disk('public')->exists($source->path_or_url)) {
            Storage::disk('public')->delete($source->path_or_url);
        }

        $source->delete();

        return back()->with('success', 'Source removed.');
    }

    protected function authorizeOwner(Business $business): void
    {
        if ($business->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
