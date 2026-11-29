<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Services\FactVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    protected FactVerificationService $verificationService;

    public function __construct(FactVerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('businesses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'confirm_duplicate' => ['nullable', 'boolean'],
        ]);

        // Duplicate business check
        if (empty($validated['confirm_duplicate'])) {
            $duplicate = $this->verificationService->checkDuplicateBusiness($validated['name'], $validated['city']);
            if ($duplicate) {
                return back()->withInput()->with('duplicate_warning', [
                    'message' => "A business named '{$validated['name']}' in '{$validated['city']}' already exists in the system. If this is a separate branch or independent entity, check 'Confirm create duplicate' below to proceed.",
                    'duplicate_id' => $duplicate->id,
                ]);
            }
        }

        $business = Business::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'city' => $validated['city'],
            'category' => $validated['category'] ?? 'General Business',
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'status' => 'draft',
        ]);

        // Add initial verified facts directly provided by the business owner
        if (!empty($validated['phone'])) {
            BusinessFact::create([
                'business_id' => $business->id,
                'source_id' => null,
                'category' => 'contact',
                'fact_name' => 'phone',
                'fact_value' => $validated['phone'],
                'source_reference' => 'Owner Direct Input',
                'verification_status' => 'verified',
                'confidence_score' => 1.00,
                'user_confirmed_at' => now(),
            ]);
        }

        if (!empty($validated['email'])) {
            BusinessFact::create([
                'business_id' => $business->id,
                'source_id' => null,
                'category' => 'contact',
                'fact_name' => 'email',
                'fact_value' => $validated['email'],
                'source_reference' => 'Owner Direct Input',
                'verification_status' => 'verified',
                'confidence_score' => 1.00,
                'user_confirmed_at' => now(),
            ]);
        }

        if (!empty($validated['address'])) {
            BusinessFact::create([
                'business_id' => $business->id,
                'source_id' => null,
                'category' => 'location',
                'fact_name' => 'address',
                'fact_value' => $validated['address'],
                'source_reference' => 'Owner Direct Input',
                'verification_status' => 'verified',
                'confidence_score' => 1.00,
                'user_confirmed_at' => now(),
            ]);
        }

        return redirect()->route('businesses.sources.index', $business)->with('success', "Business '{$business->name}' created! Now add your documents, photos, and URLs.");
    }

    public function show(Business $business)
    {
        $this->authorizeOwner($business);

        $business->load(['sources', 'facts', 'website.publication']);

        $totalFacts = $business->facts->count();
        $verifiedCount = $business->facts->where('verification_status', 'verified')->count();
        $conflictingCount = $business->facts->where('verification_status', 'conflicting')->count();
        $unverifiedCount = $business->facts->where('verification_status', 'unverified')->count();
        $requiresConfirmationCount = $business->facts->where('verification_status', 'requires_user_confirmation')->count();

        $readinessScore = $totalFacts > 0 ? round(($verifiedCount / max($totalFacts, 1)) * 100) : 0;

        return view('businesses.show', compact(
            'business',
            'totalFacts',
            'verifiedCount',
            'conflictingCount',
            'unverifiedCount',
            'requiresConfirmationCount',
            'readinessScore'
        ));
    }

    public function edit(Business $business)
    {
        $this->authorizeOwner($business);
        return view('businesses.edit', compact('business'));
    }

    public function update(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:255'],
        ]);

        $business->update($validated);

        return redirect()->route('businesses.show', $business)->with('success', 'Business details updated.');
    }

    public function destroy(Business $business)
    {
        $this->authorizeOwner($business);
        $name = $business->name;
        $business->delete();

        return redirect()->route('dashboard')->with('success', "Business '{$name}' has been deleted.");
    }

    protected function authorizeOwner(Business $business): void
    {
        if ($business->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action on this business profile.');
        }
    }
}
