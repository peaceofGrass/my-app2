<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Downloads an image from another site, e.g. one embedded in content pasted into the editor.
 *
 * The URL comes from the user, so every request (including each redirect hop) may only reach
 * public addresses: the host is resolved first, private and reserved IPs are refused, and the
 * connection is pinned to the checked IP so DNS cannot be switched in between.
 */
class RemoteImage
{
    public const MAX_SIZE = 5 * 1024 * 1024;

    public const MAX_REDIRECTS = 3;

    /**
     * The image types accepted, by MIME type, with the extension they are stored under.
     */
    public const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    /**
     * Download the image at the URL.
     *
     * @return array{contents: string, mime: string, extension: string, name: string}
     *
     * @throws RuntimeException when the URL is not allowed or does not point at a usable image
     */
    public function fetch(string $url): array
    {
        for ($hop = 0; $hop <= static::MAX_REDIRECTS; $hop++) {
            $response = $this->request($url);

            if (! $response->redirect()) {
                break;
            }

            $location = $response->header('Location');

            if ($location === '') {
                throw new RuntimeException('Redirect without a location.');
            }

            $url = $this->absolute($location, $url);
        }

        if ($response->redirect()) {
            throw new RuntimeException('Too many redirects.');
        }

        if (! $response->successful()) {
            throw new RuntimeException("The image request failed with status {$response->status()}.");
        }

        $contents = $response->body();

        if ($contents === '' || strlen($contents) > static::MAX_SIZE) {
            throw new RuntimeException('The image is empty or too large.');
        }

        // Trust the bytes, not the server's Content-Type header.
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) ?: '';

        if (! isset(static::TYPES[$mime]) || @getimagesizefromstring($contents) === false) {
            throw new RuntimeException('The URL does not point at a supported image.');
        }

        return [
            'contents' => $contents,
            'mime' => $mime,
            'extension' => static::TYPES[$mime],
            'name' => $this->name($url, static::TYPES[$mime]),
        ];
    }

    /**
     * The public IPv4/IPv6 addresses the host resolves to, or none when it is not public.
     *
     * @return array<int, string>
     */
    public function resolve(string $host): array
    {
        $host = trim($host, '[]');

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips = [$host];
        } else {
            $records = @dns_get_record($host, DNS_A | DNS_AAAA) ?: [];
            $ips = array_filter(array_map(fn (array $record) => $record['ip'] ?? $record['ipv6'] ?? null, $records));
        }

        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
                return [];
            }
        }

        return array_values($ips);
    }

    private function request(string $url): Response
    {
        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = $parts['host'] ?? '';

        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || isset($parts['user']) || isset($parts['pass'])) {
            throw new RuntimeException('Only plain http(s) URLs can be imported.');
        }

        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

        if (! in_array($port, [80, 443], true)) {
            throw new RuntimeException('Only the standard web ports can be used.');
        }

        $ips = $this->resolve($host);

        if ($ips === []) {
            throw new RuntimeException("The host [{$host}] is not a public address.");
        }

        $ip = str_contains($ips[0], ':') ? "[{$ips[0]}]" : $ips[0];

        try {
            return Http::withOptions([
                'allow_redirects' => false,
                'curl' => [CURLOPT_RESOLVE => [trim($host, '[]').":{$port}:{$ip}"]],
                // Stop reading as soon as the body is known to be too large.
                'progress' => function ($total, $downloaded) {
                    if ($total > static::MAX_SIZE || $downloaded > static::MAX_SIZE) {
                        throw new RuntimeException('The image is too large.');
                    }
                },
            ])
                ->withHeaders([
                    'Accept' => 'image/avif,image/webp,image/png,image/jpeg,image/gif,image/*;q=0.8',
                    // Many sites refuse images that are not requested from their own pages.
                    'Referer' => "{$scheme}://{$host}/",
                ])
                ->withUserAgent('Mozilla/5.0 (compatible; BlogImageImporter/1.0)')
                ->connectTimeout(5)
                ->timeout(15)
                ->get($url);
        } catch (ConnectionException|RuntimeException $e) {
            throw new RuntimeException($e->getMessage(), previous: $e);
        } catch (Throwable $e) {
            throw new RuntimeException('The image could not be downloaded.', previous: $e);
        }
    }

    private function absolute(string $location, string $base): string
    {
        if (preg_match('#^https?://#i', $location)) {
            return $location;
        }

        $parts = parse_url($base);
        $origin = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');

        if (str_starts_with($location, '//')) {
            return $parts['scheme'].':'.$location;
        }

        if (str_starts_with($location, '/')) {
            return $origin.$location;
        }

        $dir = preg_replace('#/[^/]*$#', '/', $parts['path'] ?? '/');

        return $origin.$dir.$location;
    }

    private function name(string $url, string $extension): string
    {
        $base = pathinfo(rawurldecode(parse_url($url, PHP_URL_PATH) ?: ''), PATHINFO_FILENAME);
        $base = mb_substr(preg_replace('/[^\pL\pN._-]+/u', '-', $base) ?: '', 0, 100);

        return ($base !== '' ? $base : 'image').'.'.$extension;
    }
}
