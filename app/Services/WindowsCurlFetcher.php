<?php

namespace App\Services;

use RuntimeException;

class WindowsCurlFetcher
{
    public function get(string $url): array
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('Invalid URL.');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new RuntimeException('Only HTTP and HTTPS URLs are allowed.');
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if (!$host || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            throw new RuntimeException('Invalid or local host.');
        }

        $ip = gethostbyname($host);

        if ($ip === $host ||
            !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new RuntimeException('Unsafe or unresolved destination.');
        }

      $command = [
    'curl.exe',
    '--ipv4',
    '--tlsv1.2',
    '--tls-max', '1.2',
    '--silent',
    '--show-error',
    '--connect-timeout', '15',
    '--max-time', '45',
    '--max-redirs', '0',
    '--write-out',
    "\n__HTTP_STATUS__:%{http_code}",
    '--url',
    $url,
];

        $pipes = [];

        $process = proc_open(
            $command,
            [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes,
            null,
            null,
            ['bypass_shell' => true]
        );

        if (!is_resource($process)) {
            throw new RuntimeException('Could not start Windows cURL.');
        }

        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            throw new RuntimeException('Windows cURL failed: ' . trim($error));
        }

        if (!preg_match('/\n__HTTP_STATUS__:(\d{3})$/', $output, $matches)) {
            throw new RuntimeException('Could not determine HTTP status.');
        }

        $status = (int) $matches[1];
        $body = substr($output, 0, strpos($output, "\n__HTTP_STATUS__:"));

        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Website returned HTTP {$status}. Redirects must be validated separately.");
        }

        return [
            'status' => $status,
            'body' => $body,
            'bytes' => strlen($body),
        ];
    }
}
