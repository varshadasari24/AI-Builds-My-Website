<?php

namespace Tests\Unit;

use App\Services\UrlScraperService;
use Exception;
use Tests\TestCase;

class UrlScraperServiceTest extends TestCase
{
    public function test_blocks_localhost_and_loopback_ips(): void
    {
        $service = new UrlScraperService();

        $this->expectException(Exception::class);
        $service->validateUrlSecurity('http://localhost:8000/internal-data');
    }

    public function test_blocks_private_ip_addresses(): void
    {
        $service = new UrlScraperService();

        $this->expectException(Exception::class);
        $service->validateUrlSecurity('http://192.168.1.1/admin');
    }

    public function test_blocks_non_http_schemes(): void
    {
        $service = new UrlScraperService();

        $this->expectException(Exception::class);
        $service->validateUrlSecurity('file:///etc/passwd');
    }

    public function test_permits_valid_public_https_domain(): void
    {
        $service = new UrlScraperService();

        $url = 'https://example.com/about-us';
        $validated = $service->validateUrlSecurity($url);

        $this->assertEquals($url, $validated);
    }
}
