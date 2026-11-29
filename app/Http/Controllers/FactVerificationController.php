<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Services\FactVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FactVerificationController extends Controller
{
    protected FactVerificationService $verificationService;

    public function __construct(FactVerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function index(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $status = $request->query('status', 'all');

        $query = $business->facts()->with('source')->latest();
        if (in_array($status, ['verified', 'unverified', 'conflicting', 'requires_user_confirmation'])) {
            $query->where('verification_status', $status);
        }

        $facts = $query->paginate(25)->withQueryString();

        $counts = [
            'all' => $business->facts()->count(),
            'verified' => $business->facts()->where('verification_status', 'verified')->count(),
            'conflicting' => $business->facts()->where('verification_status', 'conflicting')->count(),
            'unverified' => $business->facts()->where('verification_status', 'unverified')->count(),
            'requires_user_confirmation' => $business->facts()->where('verification_status', 'requires_user_confirmation')->count(),
        ];

        return view('facts.index', compact('business', 'facts', 'status', 'counts'));
    }

    public function conflicts(Business $business)
    {
        $this->authorizeOwner($business);

        $conflictingFacts = $business->facts()
            ->with('source')
            ->where('verification_status', 'conflicting')
            ->whereNotNull('conflict_group_id')
            ->get()
            ->groupBy('conflict_group_id');

        return view('facts.conflicts', compact('business', 'conflictingFacts'));
    }

    public function resolveConflict(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $validated = $request->validate([
            'conflict_group_id' => ['required', 'string'],
            'resolution_type' => ['required', 'in:select,custom'],
            'selected_fact_id' => ['nullable', 'required_if:resolution_type,select', 'integer'],
            'custom_value' => ['nullable', 'required_if:resolution_type,custom', 'string', 'max:500'],
            'fact_name' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        if ($validated['resolution_type'] === 'select') {
            $this->verificationService->resolveConflictWithSelection(
                $business,
                $validated['conflict_group_id'],
                $validated['selected_fact_id']
            );
        } else {
            $this->verificationService->resolveConflictWithCustomValue(
                $business,
                $validated['conflict_group_id'],
                $validated['fact_name'] ?? 'general_fact',
                $validated['custom_value'],
                $validated['category'] ?? 'general'
            );
        }

        // Re-check remaining conflicts
        $remaining = $business->facts()->where('verification_status', 'conflicting')->count();

        if ($remaining > 0) {
            return redirect()->route('businesses.facts.conflicts', $business)
                ->with('success', 'Conflict resolved! ' . $remaining . ' remaining conflict(s) to review.');
        }

        return redirect()->route('businesses.facts.index', $business)
            ->with('success', 'All conflicting facts have been resolved and verified!');
    }

    public function verify(Business $business, BusinessFact $fact)
    {
        $this->authorizeOwner($business);
        if ($fact->business_id !== $business->id) {
            abort(404);
        }

        $this->verificationService->verifyFact($fact);

        return back()->with('success', "Fact '{$fact->fact_name}' marked as verified.");
    }

    public function store(Request $request, Business $business)
    {
        $this->authorizeOwner($business);

        $validated = $request->validate([
            'category' => ['required', 'in:general,contact,location,hours,service,product,pricing,review,team'],
            'fact_name' => ['required', 'string', 'max:100'],
            'fact_value' => ['required', 'string', 'max:1000'],
            'source_reference' => ['nullable', 'string', 'max:255'],
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'source_id' => null,
            'category' => $validated['category'],
            'fact_name' => $validated['fact_name'],
            'fact_value' => $validated['fact_value'],
            'source_reference' => $validated['source_reference'] ?: 'Direct Business Owner Input',
            'verification_status' => 'verified',
            'confidence_score' => 1.00,
            'user_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Fact added and verified.');
    }

    public function update(Request $request, Business $business, BusinessFact $fact)
    {
        $this->authorizeOwner($business);
        if ($fact->business_id !== $business->id) {
            abort(404);
        }

        $validated = $request->validate([
            'fact_value' => ['required', 'string', 'max:1000'],
            'verification_status' => ['required', 'in:verified,unverified,requires_user_confirmation'],
        ]);

        $fact->update([
            'fact_value' => $validated['fact_value'],
            'verification_status' => $validated['verification_status'],
            'user_confirmed_at' => $validated['verification_status'] === 'verified' ? now() : $fact->user_confirmed_at,
        ]);

        return back()->with('success', 'Fact updated successfully.');
    }

    public function destroy(Business $business, BusinessFact $fact)
    {
        $this->authorizeOwner($business);
        if ($fact->business_id !== $business->id) {
            abort(404);
        }

        $fact->delete();

        return back()->with('success', 'Fact removed.');
    }

    protected function authorizeOwner(Business $business): void
    {
        if ($business->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
