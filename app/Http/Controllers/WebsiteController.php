<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\GeminiService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class WebsiteController extends Controller
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function generateView(Business $business)
    {
        $this->authorizeOwner($business);
        $business->load(['facts', 'sources', 'website.sections']);

        $verifiedFacts = $business->verifiedFacts;
        $conflictingFacts = $business->conflictingFacts;
        $images = $business->sources->where('type', 'image');
        $canGenerate = $verifiedFacts->count() > 0 && $conflictingFacts->count() === 0;

        return view('websites.generate', compact('business', 'verifiedFacts', 'conflictingFacts', 'images', 'canGenerate'));
    }

    public function generate(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $verifiedFacts = $business->verifiedFacts;
        if ($verifiedFacts->isEmpty()) {
            return back()->with('error', 'Cannot generate website without at least one verified business fact. Please review and verify facts first.');
        }

        if ($business->hasConflicts()) {
            return redirect()->route('businesses.facts.conflicts', $business)
                ->with('error', 'Please resolve all conflicting information before generating the website.');
        }

        $validated = $request->validate([
            'theme' => ['nullable', 'string', 'in:corporate_clean,warm_artisan,modern_dark,vibrant_retail'],
            'primary_color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'font_family' => ['nullable', 'string', 'in:sans,serif,mono'],
        ]);

        $usedFallback = false;

try {
    // Try Gemini first. If it is unavailable, build a conservative local draft.
    try {
        $result = $this->geminiService->generateWebsite($business, $verifiedFacts);
    } catch (Throwable $aiException) {
        report($aiException);

        $result = $this->buildFallbackWebsite($business, $verifiedFacts);
        $usedFallback = true;
    }

    // Validate the complete response BEFORE touching the saved website.

            // Validate the complete response BEFORE touching the saved website.
$sections = $result['sections'] ?? null;

if (!is_array($sections) || $sections === []) {
    throw new Exception('Website generation returned no valid sections. Existing website was preserved.');
}

DB::transaction(function () use ($business, $validated, $result, $sections) {
    $website = Website::where('business_id', $business->id)
        ->lockForUpdate()
        ->first();

    if (!$website) {
        $website = new Website();
        $website->business_id = $business->id;
    }

    $website->theme = $validated['theme'] ?? $result['theme'] ?? 'corporate_clean';
    $website->primary_color = $validated['primary_color'] ?? $result['primary_color'] ?? '#2563eb';
    $website->font_family = $validated['font_family'] ?? $result['font_family'] ?? 'sans';
    $website->status = 'generated';
    $website->clarification_questions = $result['clarification_questions'] ?? [];
    $website->save();

    // Delete and rebuild only inside the same transaction.
    $website->sections()->delete();

    foreach ($sections as $index => $section) {
        WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => $section['section_type'],
            'order_index' => $section['order_index'] ?? ($index + 1),
            'is_visible' => true,
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'content' => $section['content'],
        ]);
    }

    $business->update(['status' => 'generated']);
});

return redirect()->route('businesses.website.editor', $business)
    ->with(
        'success',
        $usedFallback
            ? 'A basic website draft was generated using your business information because the AI service was unavailable. You can edit it now.'
            : 'Website generated successfully using verified business facts!'
    );
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', 'Website generation failed. Your previously saved website was preserved. Details: ' . $e->getMessage());
        }
    }
/**
 * Build a conservative website draft when Gemini is unavailable.
 * Uses business identity and verified facts only.
 */
private function buildFallbackWebsite(Business $business, $verifiedFacts): array
{
    $facts = collect($verifiedFacts)->map(function ($fact) {
        return [
            'category' => (string) data_get($fact, 'category', 'general'),
            'name' => (string) data_get($fact, 'fact_name', ''),
            'value' => trim((string) data_get($fact, 'fact_value', '')),
        ];
    })->filter(fn ($fact) => $fact['value'] !== '')->values();

    if ($facts->isEmpty()) {
        throw new Exception('No verified facts are available for fallback website generation.');
    }

    $findFact = function (array $names) use ($facts): ?string {
        $fact = $facts->first(
            fn ($item) => in_array(strtolower($item['name']), $names, true)
        );

        return $fact['value'] ?? null;
    };

    $phone = $findFact(['phone', 'mobile', 'telephone']);
    $email = $findFact(['email', 'email_address']);
    $address = $findFact(['address', 'business_address']);
    $hours = $findFact(['opening_hours', 'business_hours', 'hours']);

    $city = trim((string) $business->city);
    $name = trim((string) $business->name);

    $highlightItems = $facts->take(6)->map(function ($fact) {
        $label = ucwords(str_replace('_', ' ', $fact['name']));

        return [
            'label' => $label !== '' ? $label : 'Business information',
            'value' => $fact['value'],
        ];
    })->values()->all();

    $sections = [
        [
            'section_type' => 'hero',
            'order_index' => 1,
            'title' => $name,
            'subtitle' => $city,
            'content' => [
                'headline' => $name,
                'subheadline' => $city !== '' ? 'Business information for ' . $city : '',
                'cta_text' => 'Contact Us',
                'cta_link' => '#contact',
            ],
        ],
        [
            'section_type' => 'about',
            'order_index' => 2,
            'title' => 'About ' . $name,
            'subtitle' => 'Business information',
            'content' => [
                'story' => 'Explore the business information and details provided for ' . $name . '.',
            ],
        ],
        [
            'section_type' => 'highlights',
            'order_index' => 3,
            'title' => 'Business Information',
            'subtitle' => 'Details provided for this business',
            'content' => [
                'items' => $highlightItems,
            ],
        ],
    ];

    if ($city !== '' || $address) {
        $sections[] = [
            'section_type' => 'location',
            'order_index' => count($sections) + 1,
            'title' => 'Our Location',
            'subtitle' => $city,
            'content' => [
                'city' => $city,
                'address' => $address ?? '',
            ],
        ];
    }

    $contactContent = array_filter([
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'hours' => $hours,
    ], fn ($value) => $value !== null && $value !== '');

    if ($contactContent !== []) {
        $sections[] = [
            'section_type' => 'contact',
            'order_index' => count($sections) + 1,
            'title' => 'Contact ' . $name,
            'subtitle' => 'Available contact information',
            'content' => $contactContent,
        ];
    }

    $faqItems = [];

    if ($phone) {
        $faqItems[] = [
            'question' => 'How can I contact ' . $name . '?',
            'answer' => 'You can contact the business at ' . $phone . '.',
        ];
    } elseif ($email) {
        $faqItems[] = [
            'question' => 'How can I contact ' . $name . '?',
            'answer' => 'You can email the business at ' . $email . '.',
        ];
    }

    if ($hours) {
        $faqItems[] = [
            'question' => 'What are the business hours?',
            'answer' => $hours,
        ];
    }

    if ($faqItems !== []) {
        $sections[] = [
            'section_type' => 'faq',
            'order_index' => count($sections) + 1,
            'title' => 'Frequently Asked Questions',
            'subtitle' => 'Information available about this business',
            'content' => [
                'items' => $faqItems,
            ],
        ];
    }

    $sections[] = [
        'section_type' => 'cta',
        'order_index' => count($sections) + 1,
        'title' => 'Get in Touch',
        'subtitle' => 'Find out more about ' . $name . '.',
        'content' => [
            'headline' => 'Interested in learning more?',
            'description' => 'Use the contact information provided on this website to get in touch.',
            'button_text' => 'Contact Us',
        ],
    ];

    $sections[] = [
        'section_type' => 'footer',
        'order_index' => count($sections) + 1,
        'title' => $name,
        'content' => [
            'copyright' => '© ' . date('Y') . ' ' . $name,
            'links' => [],
        ],
    ];

    return [
        'theme' => 'corporate_clean',
        'primary_color' => '#2563eb',
        'font_family' => 'sans',
        'clarification_questions' => [
            'Please provide more business details, services, products, photos and other information to make this website more complete.',
        ],
        'sections' => $sections,
    ];
}
    public function editor(Business $business)
    {
        $this->authorizeOwner($business);
        $website = $business->website()->with(['sections', 'publication'])->first();

        if (!$website) {
            return redirect()->route('businesses.website.generateView', $business)
                ->with('notice', 'Please generate your website first.');
        }

        return view('websites.editor', compact('business', 'website'));
    }

    public function preview(Business $business)
    {
        $this->authorizeOwner($business);
        $website = $business->website()->with(['sections' => function ($query) {
            $query->where('is_visible', true)->orderBy('order_index');
        }])->firstOrFail();

        return view('websites.preview', compact('business', 'website'));
    }

    public function updateTheme(Request $request, Business $business)
    {
        $this->authorizeOwner($business);
        $website = $business->website()->firstOrFail();

        $validated = $request->validate([
            'theme' => ['required', 'string', 'in:corporate_clean,warm_artisan,modern_dark,vibrant_retail'],
            'primary_color' => ['required', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'font_family' => ['required', 'string', 'in:sans,serif,mono'],
        ]);

        $website->update($validated);
        return back()->with('success', 'Theme settings updated.');
    }

    protected function authorizeOwner(Business $business): void
    {
        if ($business->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
