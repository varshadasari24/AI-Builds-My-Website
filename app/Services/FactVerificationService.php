<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessFact;
use Illuminate\Support\Str;

class FactVerificationService
{
    /**
     * Check if a business with the same name and city already exists.
     */
    public function checkDuplicateBusiness(string $name, string $city, ?int $excludeBusinessId = null): ?Business
    {
        $query = Business::whereRaw('LOWER(TRIM(name)) = ?', [strtolower(trim($name))])
            ->whereRaw('LOWER(TRIM(city)) = ?', [strtolower(trim($city))]);

        if ($excludeBusinessId) {
            $query->where('id', '!=', $excludeBusinessId);
        }

        return $query->first();
    }

    /**
     * Scan business facts and detect conflicts (different values for unique factual keys like phone, email, address, opening_hours).
     */
    public function detectAndGroupConflicts(Business $business): int
    {
        $uniqueKeys = ['phone', 'email', 'address', 'opening_hours'];
        $conflictsFound = 0;

        foreach ($uniqueKeys as $key) {
            $facts = BusinessFact::where('business_id', $business->id)
                ->where('fact_name', $key)
                ->get();

            // Group by normalized value
            $uniqueValues = $facts->groupBy(function ($fact) use ($key) {
                return $this->normalizeFactValue($key, $fact->fact_value);
            });

            // If more than 1 distinct value exists for this key, it's a conflict!
            if ($uniqueValues->count() > 1) {
                $conflictGroupId = (string) Str::uuid();

                // Only mark as conflicting if not already confirmed by user
                foreach ($facts as $fact) {
                    if (!$fact->user_confirmed_at) {
                        $fact->update([
                            'verification_status' => 'conflicting',
                            'conflict_group_id' => $conflictGroupId,
                        ]);
                        $conflictsFound++;
                    }
                }
            }
        }

        return $conflictsFound;
    }

    /**
     * Resolve a conflict group by selecting the confirmed fact.
     */
    public function resolveConflictWithSelection(Business $business, string $conflictGroupId, int $selectedFactId): void
    {
        $selectedFact = BusinessFact::where('business_id', $business->id)
            ->where('conflict_group_id', $conflictGroupId)
            ->where('id', $selectedFactId)
            ->firstOrFail();

        // Mark chosen fact as verified
        $selectedFact->update([
            'verification_status' => 'verified',
            'user_confirmed_at' => now(),
        ]);

        // Mark remaining conflicting facts in this group as unverified
        BusinessFact::where('business_id', $business->id)
            ->where('conflict_group_id', $conflictGroupId)
            ->where('id', '!=', $selectedFactId)
            ->update([
                'verification_status' => 'unverified',
            ]);
    }

    /**
     * Resolve conflict by user typing a custom confirmed value.
     */
    public function resolveConflictWithCustomValue(
        Business $business,
        string $conflictGroupId,
        string $factName,
        string $customValue,
        string $category = 'general'
    ): BusinessFact {
        // Mark all previous items in conflict group as unverified
        BusinessFact::where('business_id', $business->id)
            ->where('conflict_group_id', $conflictGroupId)
            ->update([
                'verification_status' => 'unverified',
            ]);

        // Create new confirmed verified fact
        return BusinessFact::create([
            'business_id' => $business->id,
            'source_id' => null,
            'category' => $category,
            'fact_name' => $factName,
            'fact_value' => $customValue,
            'source_reference' => 'User Manual Confirmation',
            'verification_status' => 'verified',
            'conflict_group_id' => $conflictGroupId,
            'confidence_score' => 1.00,
            'user_confirmed_at' => now(),
        ]);
    }

    /**
     * Mark an unverified fact as verified.
     */
    public function verifyFact(BusinessFact $fact): void
    {
        $fact->update([
            'verification_status' => 'verified',
            'user_confirmed_at' => now(),
        ]);
    }

    /**
     * Normalize values for comparison.
     */
    protected function normalizeFactValue(string $key, string $value): string
    {
        $cleaned = trim(strtolower($value));

        if ($key === 'phone') {
            // Strip formatting characters (+, -, ., (, ), spaces)
            return preg_replace('/\D/', '', $cleaned);
        }

        if ($key === 'email') {
            return $cleaned;
        }

        // Strip punctuation and extra spaces
        return preg_replace('/[^\w\s]/', '', $cleaned);
    }
}
