<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SourceUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_image_source(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Blue Ocean Spa',
            'city' => 'Miami',
            'status' => 'draft',
        ]);
        config(['services.gemini.key' => 'fake-gemini-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'facts' => [
                                            [
                                                'category' => 'general',
                                                'fact_name' => 'business_name',
                                                'fact_value' => 'Blue Ocean Spa',
                                                'confidence_score' => 0.95,
                                            ],
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);
        $file = UploadedFile::fake()->image('storefront.jpg', 600, 400);

        $response = $this->actingAs($user)->post(route('businesses.sources.uploadFiles', $business), [
            'files' => [$file],
        ]);

        $response->assertRedirect(route('businesses.sources.index', $business));
        $this->assertDatabaseHas('sources', [
            'business_id' => $business->id,
            'type' => 'image',
            'original_filename' => 'storefront.jpg',
            'extraction_status' => 'completed',
        ]);
    }

    public function test_image_upload_analyzes_with_gemini_vision(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Cafe Roma',
            'city' => 'Florence',
            'status' => 'draft',
        ]);

        config(['services.gemini.key' => 'fake-gemini-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'facts' => [
                                            [
                                                'category' => 'contact',
                                                'fact_name' => 'phone',
                                                'fact_value' => '+39 055 123456',
                                                'confidence_score' => 0.95
                                            ],
                                            [
                                                'category' => 'pricing',
                                                'fact_name' => 'espresso_price',
                                                'fact_value' => '€1.50',
                                                'confidence_score' => 0.98
                                            ]
                                        ]
                                    ])
                                ]
                            ]
                        ]
                    ]
                ]
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('menu_board.jpg', 800, 600);

        $response = $this->actingAs($user)->post(route('businesses.sources.uploadFiles', $business), [
            'files' => [$file],
        ]);

        $response->assertRedirect(route('businesses.sources.index', $business));

        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'category' => 'contact',
            'fact_name' => 'phone',
            'fact_value' => '+39 055 123456',
        ]);

        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'category' => 'pricing',
            'fact_name' => 'espresso_price',
            'fact_value' => '€1.50',
        ]);
    }

    public function test_user_can_add_url_source_with_mocked_http(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Green Valley Law',
            'city' => 'Seattle',
            'status' => 'draft',
        ]);

        Http::fake([
            'https://greenvalleylaw.example.com*' => Http::response(
                '<html><head><title>Green Valley Law - Attorneys</title><meta name="description" content="Seattle legal counsel"></head><body><h1>Contact us</h1><p>Call our office at 206-555-0144</p></body></html>',
                200
            ),
        ]);

        $response = $this->actingAs($user)->post(route('businesses.sources.addUrl', $business), [
            'url' => 'https://greenvalleylaw.example.com',
            'url_type' => 'website_url',
        ]);

        $response->assertRedirect(route('businesses.sources.index', $business));
        $this->assertDatabaseHas('sources', [
            'business_id' => $business->id,
            'type' => 'website_url',
            'path_or_url' => 'https://greenvalleylaw.example.com',
            'extraction_status' => 'completed',
        ]);

        // Verify fact was extracted
        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'fact_name' => 'phone',
            'fact_value' => '206-555-0144',
        ]);
    }

    public function test_user_can_add_manual_notes(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Bella Pizza',
            'city' => 'Boston',
            'status' => 'draft',
        ]);

        $notes = "Menu Pricing:\nMargherita Pizza: \$14.99\nPepperoni Pizza: \$17.50\nHours: Monday to Saturday 11am to 10pm";

        $response = $this->actingAs($user)->post(route('businesses.sources.addManualText', $business), [
            'label' => 'Standard Menu',
            'manual_text' => $notes,
        ]);

        $response->assertRedirect(route('businesses.sources.index', $business));
        $this->assertDatabaseHas('sources', [
            'business_id' => $business->id,
            'type' => 'manual',
            'extraction_status' => 'completed',
        ]);

        // Pricing facts should be extracted
        $this->assertDatabaseHas('business_facts', [
            'business_id' => $business->id,
            'category' => 'pricing',
            'fact_value' => 'Margherita Pizza: $14.99',
        ]);
    }

    
public function test_user_can_upload_pdf_and_extract_text(): void
{
    Storage::fake('public');

    $user = User::factory()->create();

    $business = Business::create([
        'user_id' => $user->id,
        'name' => 'Dental Care Co',
        'city' => 'Chicago',
        'status' => 'draft',
    ]);

    config(['services.gemini.key' => 'fake-gemini-key']);

    // Mock Gemini response with the facts expected from the PDF.
    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'facts' => [
                                        [
                                            'category' => 'contact',
                                            'fact_name' => 'phone',
                                            'fact_value' => '312-555-9011',
                                            'confidence_score' => 0.99,
                                        ],
                                        [
                                            'category' => 'pricing',
                                            'fact_name' => 'cleaning_price',
                                            'fact_value' => '$150',
                                            'confidence_score' => 0.95,
                                        ],
                                    ],
                                ]),
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    // Generate a valid PDF containing business information.
    $pdfContent = $this->generateValidPdf(
        'Doctor Office Phone: 312-555-9011 Cleanings: $150'
    );

    $file = UploadedFile::fake()->createWithContent(
        'pricelist.pdf',
        $pdfContent
    );

    $response = $this->actingAs($user)->post(
        route('businesses.sources.uploadFiles', $business),
        [
            'files' => [$file],
        ]
    );

    $response->assertRedirect(
        route('businesses.sources.index', $business)
    );

    // Verify PDF source was uploaded and processed.
    $this->assertDatabaseHas('sources', [
        'business_id' => $business->id,
        'type' => 'pdf',
        'original_filename' => 'pricelist.pdf',
        'extraction_status' => 'completed',
    ]);

    // Verify phone number was extracted and saved.
    $this->assertDatabaseHas('business_facts', [
        'business_id' => $business->id,
        'category' => 'contact',
        'fact_name' => 'phone',
        'fact_value' => '312-555-9011',
    ]);

    // Verify pricing information was extracted and saved.
    $this->assertDatabaseHas('business_facts', [
        'business_id' => $business->id,
        'category' => 'pricing',
        'fact_name' => 'cleaning_price',
        'fact_value' => '$150',
    ]);
}


    public function test_handles_corrupted_pdf_gracefully(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $business = Business::create([
            'user_id' => $user->id,
            'name' => 'Broken Doc Biz',
            'city' => 'Atlanta',
            'status' => 'draft',
        ]);
        config(['services.gemini.key' => 'fake-gemini-key']);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'facts' => [
                                            [
                                                'category' => 'general',
                                                'fact_name' => 'business_name',
                                                'fact_value' => 'Blue Ocean Spa',
                                                'confidence_score' => 0.95,
                                            ],
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);
        $file = UploadedFile::fake()->createWithContent('corrupt.pdf', 'NOT_A_REAL_PDF_DATA_HERE');

        $response = $this->actingAs($user)->post(route('businesses.sources.uploadFiles', $business), [
            'files' => [$file],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sources', [
            'business_id' => $business->id,
            'type' => 'pdf',
            'extraction_status' => 'failed',
        ]);
    }

    protected function generateValidPdf(string $text): string
    {
        $content = "BT /F1 12 Tf 72 712 Td (" . addcslashes($text, "()\n\r") . ") Tj ET";
        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>",
            4 => "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
        ];

        $out = "%PDF-1.4\n";
        $xref = [0 => "0000000000 65535 f \n"];

        for ($i = 1; $i <= 5; $i++) {
            $xref[$i] = sprintf("%010d 00000 n \n", strlen($out));
            $out .= "{$i} 0 obj\n" . $objects[$i] . "\nendobj\n";
        }

        $xrefOffset = strlen($out);
        $out .= "xref\n0 6\n";
        for ($i = 0; $i <= 5; $i++) {
            $out .= $xref[$i];
        }
        $out .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";
        return $out;
    }
}
