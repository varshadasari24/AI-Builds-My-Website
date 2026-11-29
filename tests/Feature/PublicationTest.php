<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Publication;
use App\Models\User;
use App\Models\Website;
use App\Models\WebsiteSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_publish_website(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Nordic Cafe',
            'city' => 'Minneapolis',
            'status' => 'generated',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'theme' => 'warm_artisan',
            'status' => 'generated',
        ]);

        WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => 'hero',
            'order_index' => 1,
            'is_visible' => true,
            'title' => 'Nordic Specialty Roast',
            'content' => ['headline' => 'Pure Nordic Flavors'],
        ]);

        $response = $this->actingAs($user)->post(
            route('businesses.website.publish', $business),
            ['slug' => 'nordic-cafe-minneapolis']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('publications', [
            'website_id' => $website->id,
            'slug' => 'nordic-cafe-minneapolis',
            'is_active' => true,
        ]);

        $this->assertEquals('published', $business->fresh()->status);
        $this->assertEquals('published', $website->fresh()->status);
    }

    public function test_public_can_visit_published_website_and_increments_views(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Zen Spa',
            'city' => 'San Jose',
            'status' => 'published',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'theme' => 'corporate_clean',
            'status' => 'published',
        ]);

        $publication = Publication::create([
            'website_id' => $website->id,
            'slug' => 'zen-spa-san-jose',
            'published_at' => now(),
            'is_active' => true,
            'view_count' => 0,
            'snapshot_data' => [
                'theme' => 'corporate_clean',
                'sections' => [
                    [
                        'section_type' => 'hero',
                        'title' => 'Tranquility Awaits',
                        'content' => ['headline' => 'Welcome to Zen Spa']
                    ]
                ]
            ]
        ]);

        // Public visitor (no auth)
        $response = $this->get('/sites/zen-spa-san-jose');
        $response->assertStatus(200);
        $response->assertSee('Welcome to Zen Spa');

        $publication->refresh();
        $this->assertEquals(1, $publication->view_count);
    }

    public function test_unpublished_website_returns_404_to_public(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Offline Business',
            'city' => 'Austin',
            'status' => 'generated',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'status' => 'generated',
        ]);

        Publication::create([
            'website_id' => $website->id,
            'slug' => 'offline-biz',
            'published_at' => now(),
            'is_active' => false, // Unpublished
            'view_count' => 5,
        ]);

        $response = $this->get('/sites/offline-biz');
        $response->assertStatus(404);
    }
}
