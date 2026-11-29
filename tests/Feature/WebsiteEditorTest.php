<?php

namespace Tests\Feature;
use App\Models\BusinessFact;
use App\Models\Business;
use App\Models\User;
use App\Models\Website;
use App\Models\WebsiteSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_section_content(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Elite Motors',
            'city' => 'Detroit',
            'status' => 'generated',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'theme' => 'corporate_clean',
            'status' => 'generated',
        ]);

        $section = WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => 'hero',
            'order_index' => 1,
            'is_visible' => true,
            'title' => 'Original Title',
            'subtitle' => 'Original Subtitle',
            'content' => ['headline' => 'Old Headline'],
        ]);

        $response = $this->actingAs($user)->put(
            route('businesses.website.sections.update', [$business, $section]),
            [
                'title' => 'Updated Premium Title',
                'subtitle' => 'New refined subtitle',
                'content_json' => json_encode(['headline' => 'New Headline', 'badge' => 'Certified']),
            ]
        );

        $response->assertRedirect();
        $section->refresh();

        $this->assertEquals('Updated Premium Title', $section->title);
        $this->assertEquals('New refined subtitle', $section->subtitle);
        $this->assertEquals('New Headline', $section->content['headline']);
    }

    public function test_user_can_toggle_section_visibility(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Artisan Coffee',
            'city' => 'Portland',
            'status' => 'generated',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'status' => 'generated',
        ]);

        $section = WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => 'pricing',
            'order_index' => 3,
            'is_visible' => true,
            'content' => ['items' => []],
        ]);

        $response = $this->actingAs($user)->post(
            route('businesses.website.sections.toggle', [$business, $section])
        );

        $response->assertRedirect();
        $section->refresh();
        $this->assertFalse($section->is_visible);
    }

    public function test_user_can_regenerate_individual_section_with_ai(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Speedy Plumbing',
            'city' => 'Atlanta',
            'status' => 'generated',
        ]);
        BusinessFact::create([
    'business_id' => $business->id,
    'category' => 'general',
    'fact_name' => 'business_description',
    'fact_value' => 'Plumbing business in Atlanta',
    'verification_status' => 'verified',
]);

        $website = Website::create([
            'business_id' => $business->id,
            'status' => 'generated',
        ]);

        $section = WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => 'hero',
            'order_index' => 1,
            'is_visible' => true,
            'title' => 'Plumbing Services',
            'content' => ['headline' => 'Standard Plumbing'],
        ]);

        config(['services.gemini.key' => 'fake-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'title' => '24/7 Rapid Emergency Plumbing',
                                        'subtitle' => 'Atlanta trusted plumbers',
                                        'content' => [
                                            'headline' => 'Never Wait In An Emergency',
                                            'cta_text' => 'Call 24/7'
                                        ]
                                    ])
                                ]
                            ]
                        ]
                    ]
                ]
            ], 200),
        ]);

        $response = $this->actingAs($user)->post(
            route('businesses.website.sections.regenerate', [$business, $section]),
            ['user_guidance' => 'Make it focused on 24/7 emergency calls']
        );

        $response->assertRedirect();
        $section->refresh();

        $this->assertEquals('24/7 Rapid Emergency Plumbing', $section->title);
        $this->assertEquals('Never Wait In An Emergency', $section->content['headline']);
    }
}
