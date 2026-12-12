<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AntiHackShield
{
    private const BLOCKED_PATHS = [
        '.env',
        '.git',
        '.htaccess',
        'wp-login',
        'wp-admin',
        'wp-content',
        'wp-includes',
        'xmlrpc.php',
        'phpmyadmin',
        'pma',
        'eval-stdin.php',
        'phpunit',
        'vendor/phpunit',
        'composer.json',
        'composer.lock',
        'artisan',
        'storage/logs',
    ];

    private const BLOCKED_EXTENSIONS = [
        '.sql',
        '.bak',
        '.old',
        '.swp',
        '.tar',
        '.gz',
        '.phar',
    ];

    private const MALICIOUS_QUERY_PATTERNS = [
        '/\.\.[\/\\\\]/i',
        '/%2e%2e/i',
        '/<\s*script/i',
        '/javascript\s*:/i',
        '/union\s+(all\s+)?select/i',
        '/information_schema/i',
        '/\b(sleep|benchmark)\s*\(/i',
        '/\b(base64_decode|eval|exec|system|shell_exec|passthru|proc_open)\s*\(/i',
        '/(php|expect|phar):\/\//i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip() ?: 'unknown';

        // 1. Reject temporarily banned attacker IPs
        if (Cache::has('antihack_ban:' . $ip)) {
            return response('Access denied.', 403);
        }

        $path = strtolower(ltrim($request->path(), '/'));
        $rawUri = strtolower($request->getRequestUri());

        // 2. Block path traversal anywhere in URI
        if (str_contains($rawUri, '../') || str_contains($rawUri, '..\\') || str_contains($rawUri, '%2e%2e')) {
            return $this->blockRequest($request, $ip, 'Path traversal attempt');
        }

        // 3. Block common vulnerability scanner / sensitive file probes
        foreach (self::BLOCKED_PATHS as $needle) {
            if ($path === $needle || str_starts_with($path, $needle . '/') || str_contains($path, '/' . $needle)) {
                return $this->blockRequest($request, $ip, "Sensitive path probe: {$needle}");
            }
        }

        foreach (self::BLOCKED_EXTENSIONS as $ext) {
            if (str_ends_with($path, $ext)) {
                return $this->blockRequest($request, $ip, "Blocked file extension probe: {$ext}");
            }
        }

        // 4. Scan query string for SQLi / XSS / RCE signatures
        $queryString = (string) $request->getQueryString();
        if ($queryString !== '') {
            $decodedQuery = urldecode($queryString);
            foreach (self::MALICIOUS_QUERY_PATTERNS as $pattern) {
                if (preg_match($pattern, $decodedQuery)) {
                    return $this->blockRequest($request, $ip, 'Malicious query payload detected');
                }
            }
        }

        return $next($request);
    }

    private function blockRequest(Request $request, string $ip, string $reason): Response
    {
        $hitsKey = 'antihack_hits:' . $ip;
        $hits = (int) Cache::get($hitsKey, 0) + 1;
        Cache::put($hitsKey, $hits, now()->addMinutes(15));

        if ($hits >= 5) {
            Cache::put('antihack_ban:' . $ip, true, now()->addMinutes(15));
        }

        Log::warning('AntiHackShield blocked request', [
            'ip'     => $ip,
            'reason' => $reason,
            'url'    => $request->fullUrl(),
            'ua'     => $request->userAgent(),
            'hits'   => $hits,
        ]);

        return response('Forbidden.', 403);
    }
}
