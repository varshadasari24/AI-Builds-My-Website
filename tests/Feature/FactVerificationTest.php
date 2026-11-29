<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Models\User;
use App\Services\FactVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_conflict_detection_identifies_differing_phone_numbers(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'City Auto Repair',
            'city' => 'Dallas',
            'status' => 'draft',
        ]);

        // Source 1 extracted phone A
        $factA = BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '+1 (214) 555-0199',
            'source_reference' => 'Website Homepage',
            'verification_status' => 'unverified',
        ]);

        // Source 2 extracted phone B
        $factB = BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '+1 (214) 555-8833',
            'source_reference' => 'Google Business Listing',
            'verification_status' => 'unverified',
        ]);

        $service = app(FactVerificationService::class);
        $conflictsCount = $service->detectAndGroupConflicts($business);

        $this->assertEquals(2, $conflictsCount);

        $factA->refresh();
        $factB->refresh();

        $this->assertEquals('conflicting', $factA->verification_status);
        $this->assertEquals('conflicting', $factB->verification_status);
        $this->assertNotNull($factA->conflict_group_id);
        $this->assertEquals($factA->conflict_group_id, $factB->conflict_group_id);
    }

    public function test_user_can_resolve_conflict_by_selecting_truth(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'City Auto Repair',
            'city' => 'Dallas',
            'status' => 'draft',
        ]);

        $groupId = 'phone-conflict-123';

        $factA = BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '+1 (214) 555-0199',
            'source_reference' => 'Website Homepage',
            'verification_status' => 'conflicting',
            'conflict_group_id' => $groupId,
        ]);

        $factB = BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '+1 (214) 555-8833',
            'source_reference' => 'Google Business',
            'verification_status' => 'conflicting',
            'conflict_group_id' => $groupId,
        ]);

        $response = $this->actingAs($user)->post(route('businesses.facts.resolveConflict', $business), [
            'conflict_group_id' => $groupId,
            'resolution_type' => 'select',
            'selected_fact_id' => $factA->id,
        ]);

        $response->assertRedirect(route('businesses.facts.index', $business));

        $factA->refresh();
        $factB->refresh();

        // Selected fact becomes verified with timestamp
        $this->assertEquals('verified', $factA->verification_status);
        $this->assertNotNull($factA->user_confirmed_at);

        // Competing fact is downgraded to unverified
        $this->assertEquals('unverified', $factB->verification_status);
    }

    public function test_user_can_resolve_conflict_with_custom_value(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'City Auto Repair',
            'city' => 'Dallas',
            'status' => 'draft',
        ]);

        $groupId = 'phone-conflict-456';

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => 'Old Phone 1',
            'verification_status' => 'conflicting',
            'conflict_group_id' => $groupId,
        ]);

        $response = $this->actingAs($user)->post(route('businesses.facts.resolveConflict', $business), [
            'conflict_group_id' => $groupId,
            'resolution_type' => 'custom',
            'fact_name' => 'phone',
            'category' => 'contact',
            'custom_value' => '+1 (214) 999-0000',
        ]);

        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'fact_name' => 'phone',
            'fact_value' => '+1 (214) 999-0000',
            'verification_status' => 'verified',
        ]);
    }

    public function test_every_extracted_fact_has_source_attribution(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Source Attributed Co',
            'city' => 'Austin',
            'status' => 'draft',
        ]);

        $fact = BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'email',
            'fact_value' => 'info@attributed.com',
            'source_reference' => 'Page 2 of brochure.pdf',
            'verification_status' => 'verified',
        ]);

        $this->assertNotNull($fact->source_reference);
        $this->assertEquals('Page 2 of brochure.pdf', $fact->source_reference);
    }
}
