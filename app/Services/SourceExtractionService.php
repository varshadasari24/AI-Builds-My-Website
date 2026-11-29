<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Models\Source;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;
use Throwable;

class SourceExtractionService
{
    public function __construct(
        protected GeminiService $geminiService,
        protected UrlScraperService $urlScraperService,
        protected FactVerificationService $factVerificationService
    ) {
    }

    /** Process one uploaded, linked, or owner-entered source. Returns true on success. */
    public function process(Source $source): bool
    {
        $source->update([
            'extraction_status' => 'processing',
            'error_message' => null,
        ]);

        try {
            $facts = [];
            $sourceReference = $source->original_filename ?: $source->path_or_url;

            switch ($source->type) {
                case 'manual':
                    $facts = $this->processManualEntry($source);
                    break;

                case 'website_url':
                case 'social_url':
                case 'google_business_url':
                    $facts = $this->processUrlSource($source, $sourceReference);
                    break;

                case 'pdf':
                    $facts = $this->processPdfSource($source, $sourceReference);
                    break;

                case 'image':
                    $facts = $this->processImageSource($source, $sourceReference);
                    break;

                default:
                    throw new Exception('Unsupported source type: ' . $source->type);
            }

            $defaultStatus = $source->type === 'manual' ? 'verified' : 'unverified';
            $this->storeExtractedFacts($source->business, $source, $facts, $defaultStatus);
            $this->factVerificationService->detectAndGroupConflicts($source->business);

            $source->update([
                'extraction_status' => 'completed',
                'error_message' => null,
            ]);

            return true;
        } catch (Throwable $e) {
            $safeMessage = $this->safeErrorMessage($e->getMessage());
            $source->update([
                'extraction_status' => 'failed',
                'error_message' => $safeMessage,
            ]);

            Log::warning('Source extraction failed.', [
                'source_id' => $source->id,
                'business_id' => $source->business_id,
                'type' => $source->type,
                'error' => $safeMessage,
            ]);

            return false;
        }
    }

    protected function processManualEntry(Source $source): array
    {
        $text = trim((string) ($source->extracted_text ?? ''));
        if ($text === '') {
            throw new Exception('Manual business information is empty.');
        }

        return $this->geminiService->extractFactsFromText($text, 'Manual Owner Entry');
    }

    protected function processUrlSource(Source $source, string $sourceReference): array
    {
        $scraped = $this->urlScraperService->scrape($source->path_or_url);
        $textParts = array_filter([
            $scraped['title'] ?? '',
            $scraped['description'] ?? '',
            $scraped['social_meta']['og_title'] ?? '',
            $scraped['social_meta']['og_description'] ?? '',
            $scraped['text'] ?? '',
        ], static fn ($part) => trim((string) $part) !== '');

        $text = trim(implode("\n", $textParts));
        if ($text === '') {
            throw new Exception('No readable text could be extracted from this URL.');
        }

        $source->update([
            'extracted_text' => mb_substr($text, 0, 30000),
            'metadata' => [
                'url' => $scraped['url'] ?? $source->path_or_url,
                'title' => $scraped['title'] ?? null,
                'description' => $scraped['description'] ?? null,
                'social_meta' => $scraped['social_meta'] ?? [],
            ],
        ]);

        return $this->geminiService->extractFactsFromText($text, $sourceReference);
    }

    protected function processPdfSource(Source $source, string $sourceReference): array
    {
        if (!Storage::disk('public')->exists($source->path_or_url)) {
            throw new Exception('The uploaded PDF file is missing from public storage.');
        }

        $absolutePath = Storage::disk('public')->path($source->path_or_url);
        $parser = new PdfParser();
        $pdf = $parser->parseFile($absolutePath);
        $text = trim((string) $pdf->getText());

        if ($text === '') {
            throw new Exception('No selectable text was found in this PDF. Scanned PDFs need OCR before fact extraction.');
        }

        $text = mb_substr($text, 0, 30000);
        $source->update(['extracted_text' => $text]);

        return $this->geminiService->extractFactsFromText($text, $sourceReference);
    }

    protected function processImageSource(Source $source, string $sourceReference): array
    {
        if (!Storage::disk('public')->exists($source->path_or_url)) {
            throw new Exception('The uploaded image file is missing from public storage.');
        }

        $absolutePath = Storage::disk('public')->path($source->path_or_url);
        return $this->geminiService->extractFactsFromImage($absolutePath, $sourceReference);
    }

    /** Store extracted facts without upgrading an existing fact's verification state. */
    protected function storeExtractedFacts(
        Business $business,
        Source $source,
        array $facts,
        string $defaultStatus = 'unverified'
    ): void {
        $allowedStatuses = ['unverified', 'verified', 'requires_user_confirmation'];
        if (!in_array($defaultStatus, $allowedStatuses, true)) {
            $defaultStatus = 'unverified';
        }

        DB::transaction(function () use ($business, $source, $facts, $defaultStatus) {
            foreach ($facts as $fact) {
                if (!is_array($fact)) {
                    continue;
                }

                $factName = trim((string) ($fact['fact_name'] ?? ''));
                $factValue = trim((string) ($fact['fact_value'] ?? ''));
                if ($factName === '' || $factValue === '') {
                    continue;
                }

                $exists = BusinessFact::where('business_id', $business->id)
                    ->where('fact_name', $factName)
                    ->where('fact_value', $factValue)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $category = (string) ($fact['category'] ?? 'general');
                $allowedCategories = ['general', 'contact', 'location', 'hours', 'service', 'product', 'pricing', 'review', 'team'];
                if (!in_array($category, $allowedCategories, true)) {
                    $category = 'general';
                }

                $confidence = is_numeric($fact['confidence_score'] ?? null)
                    ? (float) $fact['confidence_score'] : 0.5;

                BusinessFact::create([
                    'business_id' => $business->id,
                    'source_id' => $source->id,
                    'category' => $category,
                    'fact_name' => mb_substr($factName, 0, 255),
                    'fact_value' => mb_substr($factValue, 0, 60000),
                    'source_reference' => mb_substr((string) ($fact['source_reference'] ?? $source->path_or_url), 0, 255),
                    'verification_status' => $defaultStatus,
                    'confidence_score' => max(0.0, min(1.0, $confidence)),
                ]);
            }
        });
    }

    protected function safeErrorMessage(string $message): string
    {
        $message = trim(strip_tags($message));
        if (function_exists('iconv')) {
            $converted = iconv('UTF-8', 'UTF-8//IGNORE', $message);
            if ($converted !== false) {
                $message = $converted;
            }
        }

        return mb_substr($message, 0, 5000);
    }
}
