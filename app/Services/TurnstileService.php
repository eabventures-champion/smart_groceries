<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.turnstile.site_key'))
            && !empty(config('services.turnstile.secret_key'));
    }

    public function isActive(): bool
    {
        $enabled = (bool) config('services.turnstile.enabled', true);

        if (!$enabled) {
            return false;
        }

        if (!$this->isConfigured()) {
            if (!app()->environment('testing') && Cache::add('turnstile_missing_keys_warned', 1, 3600)) {
                Log::warning('Cloudflare Turnstile is enabled, but TURNSTILE_SITE_KEY or TURNSTILE_SECRET_KEY is not configured.');
            }

            return false;
        }

        return true;
    }

    public function siteKey(): ?string
    {
        $key = config('services.turnstile.site_key');

        return is_string($key) && trim($key) !== '' ? trim($key) : null;
    }

    /**
     * Verify a Cloudflare Turnstile response token.
     *
     * @return array{success: bool, error: ?string, codes: array<int, string>}
     */
    public function verify(?string $token, ?string $ip = null): array
    {
        if (!$this->isActive()) {
            return [
                'success' => true,
                'error' => null,
                'codes' => [],
            ];
        }

        $token = is_string($token) ? trim($token) : '';
        if ($token === '') {
            return [
                'success' => false,
                'error' => 'Please complete the security verification check.',
                'codes' => ['missing-input-response'],
            ];
        }

        $payload = [
            'secret' => (string) config('services.turnstile.secret_key'),
            'response' => $token,
        ];

        if ($ip) {
            $payload['remoteip'] = $ip;
        }

        try {
            $response = Http::asForm()
                ->timeout(6)
                ->post((string) config('services.turnstile.verify_url'), $payload);

            if (!$response->successful()) {
                Log::warning('Cloudflare Turnstile siteverify HTTP error.', [
                    'status' => $response->status(),
                    'ip' => $ip,
                ]);

                return [
                    'success' => false,
                    'error' => 'Security verification failed. Please try again.',
                    'codes' => ['http-' . $response->status()],
                ];
            }

            $data = $response->json();
            $success = is_array($data) && ($data['success'] ?? false) === true;
            $codes = is_array($data) && isset($data['error-codes']) && is_array($data['error-codes'])
                ? array_values($data['error-codes'])
                : [];

            if (!$success) {
                Log::warning('Cloudflare Turnstile verification rejected.', [
                    'ip' => $ip,
                    'codes' => $codes,
                ]);

                return [
                    'success' => false,
                    'error' => 'Security verification failed or expired. Please try again.',
                    'codes' => $codes,
                ];
            }

            return [
                'success' => true,
                'error' => null,
                'codes' => [],
            ];
        } catch (\Throwable $e) {
            Log::warning('Cloudflare Turnstile verification exception: ' . $e->getMessage(), [
                'ip' => $ip,
            ]);

            return [
                'success' => false,
                'error' => 'Unable to verify security check right now. Please try again.',
                'codes' => ['verification-exception'],
            ];
        }
    }
}
