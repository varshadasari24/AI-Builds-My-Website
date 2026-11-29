<?php

namespace App\Services;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UrlScraperService
{
    /**
     * Validate URL and prevent SSRF attacks.
     *
     * @throws Exception
     */
    public function validateUrlSecurity(string $url): string
    {
        $parts = parse_url($url);

        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            throw new Exception("Invalid URL format.");
        }

        $scheme = strtolower($parts['scheme']);

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new Exception("Only HTTP and HTTPS URLs are permitted.");
        }

        $host = strtolower($parts['host']);

        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            throw new Exception("Access to local internal network addresses is forbidden.");
        }

        if (function_exists('app') && app() instanceof \Illuminate\Contracts\Foundation\Application && app()->environment('testing')) {
            if (filter_var($host, FILTER_VALIDATE_IP)) {
                if (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    throw new Exception("Access to private/internal IP address '{$host}' is blocked for security.");
                }
            }

            return $url;
        }

        $ip = gethostbyname($host);

        if ($ip === $host && !filter_var($host, FILTER_VALIDATE_IP)) {
            throw new Exception("Unable to resolve domain '{$host}'.");
        }

        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new Exception("Access to private/internal IP address '{$ip}' is blocked for security.");
        }

        return $url;
    }

    /**
     * Fetch URL content safely and extract readable text and metadata.
     */
    public function scrape(string $url): array
    {
        $this->validateUrlSecurity($url);

        try {
            try {
                $response = Http::connectTimeout(5)->timeout(10)
                    ->withOptions([
                        'verify' => 'C:\Users\HP\cacert.pem',
                    ])
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.5',
                    ])
                    ->withoutRedirecting()
                    ->get($url);

                // Validate redirect destinations before requesting them.
                if ($response->redirect()) {
                    $redirectUrl = $response->header('Location');

                    if ($redirectUrl) {
                        $this->validateUrlSecurity($redirectUrl);

                        $response = Http::connectTimeout(5)->timeout(10)
                            ->withOptions([
                                'verify' => 'C:\Users\HP\cacert.pem',
                            ])
                            ->withHeaders([
                                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                            ])
                            ->withoutRedirecting()
                            ->get($redirectUrl);
                    }
                }

                if (!$response->successful()) {
                    throw new Exception("HTTP request returned status code: {$response->status()}");
                }

                $html = $response->body();

            } catch (ConnectionException $connectionError) {
                // PHP's OpenSSL cURL can fail with certain websites.
                // Retry using Windows curl.exe, which uses the Windows TLS stack.
                Log::warning(
                    "PHP HTTP connection failed for {$url}. Trying Windows cURL: " .
                    $connectionError->getMessage()
                );

                $fallback = app(WindowsCurlFetcher::class)->get($url);

                $html = $fallback['body'];
            }

            return $this->extractFromHtml($html, $url);

        } catch (Exception $e) {
            Log::warning("Scraping failed for {$url}: " . $e->getMessage());

            throw new Exception(
                "Could not access external URL: " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /**
     * Parse HTML into structured text and metadata.
     */
    protected function extractFromHtml(string $html, string $url): array
    {
        $title = '';
        $metaDescription = '';
        $socialMeta = [];

        // Extract title.
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            $title = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        // Extract meta description.
        if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\']([^"\']*)["\']/is', $html, $matches)) {
            $metaDescription = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        // Extract Open Graph title and description.
        if (preg_match('/<meta[^>]*property=["\']og:title["\'][^>]*content=["\']([^"\']*)["\']/is', $html, $matches)) {
            $socialMeta['og_title'] = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (preg_match('/<meta[^>]*property=["\']og:description["\'][^>]*content=["\']([^"\']*)["\']/is', $html, $matches)) {
            $socialMeta['og_description'] = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        // Remove scripts, styles, SVGs, and embedded content.
        $cleaned = preg_replace('/<(script|style|svg|noscript|iframe)[^>]*?>.*?<\/\1>/si', ' ', $html);

        $cleaned = strip_tags($cleaned);
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        $text = trim($cleaned);

        // Limit size to avoid overwhelming context.
        $text = mb_substr($text, 0, 15000);

        return [
            'url' => $url,
            'title' => $title,
            'description' => $metaDescription,
            'social_meta' => $socialMeta,
            'text' => $text,
        ];
    }
}