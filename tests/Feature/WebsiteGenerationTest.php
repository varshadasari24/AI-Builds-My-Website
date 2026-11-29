<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Models\User;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_generate_website_without_verified_facts(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Empty Facts Biz',
            'city' => 'Denver',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)->post(route('businesses.website.generate', $business));
        $response->assertSessionHas('error');
    }

    public function test_cannot_generate_website_with_unresolved_conflicts(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Conflicted Biz',
            'city' => 'Denver',
            'status' => 'draft',
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '111-222-3333',
            'verification_status' => 'verified',
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '444-555-6666',
            'verification_status' => 'conflicting',
            'conflict_group_id' => 'conf-1',
        ]);

        $response = $this->actingAs($user)->post(route('businesses.website.generate', $business));
        $response->assertRedirect(route('businesses.facts.conflicts', $business));
    }

    public function test_generates_website_with_mocked_gemini_response(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Horizon Fitness',
            'city' => 'Phoenix',
            'category' => 'Fitness Gym',
            'status' => 'draft',
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '602-555-0199',
            'verification_status' => 'verified',
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'service',
            'fact_name' => 'service_offering',
            'fact_value' => 'Personal Training & HIIT',
            'verification_status' => 'verified',
        ]);

        $geminiPayload = [
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'theme' => 'corporate_clean',
                                    'primary_color' => '#2563eb',
                                    'font_family' => 'sans',
                                    'clarification_questions' => [],
                                    'sections' => [
                                        [
                                            'section_type' => 'hero',
                                            'order_index' => 1,
                                            'title' => 'Transform Your Strength',
                                            'subtitle' => 'Personal training in Phoenix',
                                            'content' => [
                                                'headline' => 'Welcome to Horizon Fitness',
                                                'subheadline' => 'Dedicated fitness studio in Phoenix.',
                                                'cta_text' => 'Join Now',
                                                'cta_link' => '#contact'
                                            ]
                                        ],
                                        [
                                            'section_type' => 'services',
                                            'order_index' => 2,
                                            'title' => 'Training Programs',
                                            'subtitle' => 'Targeted coaching',
                                            'content' => [
                                                'items' => [
                                                    ['name' => 'Personal Training & HIIT', 'description' => 'Customized coaching plans.']
                                                ]
                                            ]
                                        ],
                                        [
                                            'section_type' => 'contact',
                                            'order_index' => 3,
                                            'title' => 'Reach Out',
                                            'subtitle' => 'Call us today',
                                            'content' => [
                                                'phone' => '602-555-0199',
                                                'email' => 'Not provided',
                                                'address' => 'Phoenix',
                                                'hours' => 'Hours on request'
                                            ]
                                        ]
                                    ]
                                ])
                            ]
                        ]
                    ]
                ]
            ]
        ];

        config(['services.gemini.key' => 'fake-test-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response($geminiPayload, 200),
        ]);

        $response = $this->actingAs($user)->post(route('businesses.website.generate', $business), [
            'theme' => 'corporate_clean',
            'primary_color' => '#2563eb',
            'font_family' => 'sans',
        ]);

        $response->assertRedirect(route('businesses.website.editor', $business));

        $this->assertDatabaseHas('websites', [
            'business_id' => $business->id,
            'theme' => 'corporate_clean',
            'status' => 'generated',
        ]);

        $this->assertDatabaseHas('website_sections', [
            'section_type' => 'hero',
            'title' => 'Transform Your Strength',
        ]);

        $this->assertDatabaseHas('website_sections', [
            'section_type' => 'services',
            'title' => 'Training Programs',
        ]);
    }

    public function test_gemini_api_failure_falls_back_gracefully_without_crashing(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Resilient Bakery',
            'city' => 'Chicago',
            'status' => 'draft',
        ]);

        BusinessFact::create([
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '312-555-1122',
            'verification_status' => 'verified',
        ]);

        config(['services.gemini.key' => 'fake-test-key']);

        // Gemini returns 500 error / unavailable
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $response = $this->actingAs($user)->post(route('businesses.website.generate', $business));

        // It should not throw a fatal error or crash; it gracefully falls back
        $response->assertRedirect(route('businesses.website.editor', $business));
        $this->assertDatabaseHas('websites', [
            'business_id' => $business->id,
            'status' => 'generated',
        ]);

        $this->assertDatabaseHas('website_sections', [
            'section_type' => 'hero',
        ]);
    }
}
