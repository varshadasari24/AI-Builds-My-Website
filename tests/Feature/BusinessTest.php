<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_business(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/businesses', [
            'name' => 'Apex Dental Studio',
            'city' => 'San Francisco',
            'category' => 'Dental Healthcare',
            'description' => 'Comprehensive family dental clinic.',
            'phone' => '+1 (555) 123-4567',
            'email' => 'hello@apexdental.com',
            'address' => '456 Market St, San Francisco, CA',
            'website_url' => 'https://apexdental.example.com',
        ]);

        $business = Business::where('name', 'Apex Dental Studio')->first();
        $this->assertNotNull($business);
        $this->assertEquals($user->id, $business->user_id);

        $response->assertRedirect(route('businesses.sources.index', $business));

        // Verify initial verified facts were saved from owner input
        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'fact_name' => 'phone',
            'fact_value' => '+1 (555) 123-4567',
            'verification_status' => 'verified',
        ]);

        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'fact_name' => 'email',
            'fact_value' => 'hello@apexdental.com',
            'verification_status' => 'verified',
        ]);
    }

    public function test_duplicate_business_name_and_city_triggers_warning_unless_confirmed(): void
    {
        $user = User::factory()->create();

        Business::create([
            'user_id' => $user->id,
            'name' => 'Sunset Bakery',
            'city' => 'Austin',
            'category' => 'Bakery',
            'status' => 'draft',
        ]);

        // Second attempt with exact same name & city without confirmation
        $response = $this->actingAs($user)->post('/businesses', [
            'name' => 'Sunset Bakery',
            'city' => 'Austin',
            'category' => 'Bakery',
        ]);

        $response->assertSessionHas('duplicate_warning');

        // Confirming duplicate proceeds
        $response2 = $this->actingAs($user)->post('/businesses', [
            'name' => 'Sunset Bakery',
            'city' => 'Austin',
            'category' => 'Bakery',
            'confirm_duplicate' => true,
        ]);

        $response2->assertSessionHasNoErrors();
        $this->assertEquals(2, Business::where('name', 'Sunset Bakery')->where('city', 'Austin')->count());
    }

    public function test_tenant_isolation_prevents_user_from_accessing_another_users_business(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $business = Business::create([
            'user_id' => $userA->id,
            'name' => 'User A Business',
            'city' => 'Chicago',
            'status' => 'draft',
        ]);

        // User B tries to view User A's business
        $response = $this->actingAs($userB)->get(route('businesses.show', $business));
        $response->assertStatus(403);

        // User B tries to update User A's business
        $response = $this->actingAs($userB)->put(route('businesses.update', $business), [
            'name' => 'Hijacked Business',
            'city' => 'Chicago',
        ]);
        $response->assertStatus(403);
    }

    public function test_user_can_manage_multiple_businesses(): void
    {
        $user = User::factory()->create();

        $biz1 = Business::create([
            'user_id' => $user->id,
            'name' => 'First Venture',
            'city' => 'San Jose',
            'status' => 'draft',
        ]);

        $biz2 = Business::create([
            'user_id' => $user->id,
            'name' => 'Second Venture',
            'city' => 'San Francisco',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('First Venture');
        $response->assertSee('Second Venture');
        $this->assertEquals(2, $user->businesses()->count());
    }
}
