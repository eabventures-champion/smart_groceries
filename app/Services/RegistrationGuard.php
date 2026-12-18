<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class RegistrationGuard
{
    public static function honeypotFieldName(): string
    {
        return (string) config('registration_protection.honeypot_field', 'website_url');
    }

    public static function timestampFieldName(): string
    {
        return (string) config('registration_protection.timestamp_field', '_sg_form_ts');
    }

    public static function generateTimestampToken(?int $timestamp = null): string
    {
        return Crypt::encryptString((string) ($timestamp ?? now()->timestamp));
    }

    /**
     * Evaluate honeypot and form-fill timing traps.
     *
     * @return array{field: string, message: string}|null
     */
    public function validateBotTraps(Request $request): ?array
    {
        $honeypotField = self::honeypotFieldName();
        if ($request->filled($honeypotField)) {
            Log::warning('Registration blocked by honeypot field.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->input('email'),
            ]);

            return [
                'field' => 'name',
                'message' => 'Unable to process registration. Please try again.',
            ];
        }

        if (!config('registration_protection.timing_enabled', true)) {
            return null;
        }

        $tsField = self::timestampFieldName();
        $rawToken = $request->input($tsField);

        if (!is_string($rawToken) || trim($rawToken) === '') {
            Log::warning('Registration blocked due to missing form timestamp token.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->input('email'),
            ]);

            return [
                'field' => 'name',
                'message' => 'Your registration form expired or is invalid. Please refresh the page and try again.',
            ];
        }

        try {
            $decrypted = Crypt::decryptString($rawToken);
        } catch (\Throwable $e) {
            Log::warning('Registration blocked due to invalid form timestamp token.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->input('email'),
            ]);

            return [
                'field' => 'name',
                'message' => 'Your registration form expired or is invalid. Please refresh the page and try again.',
            ];
        }

        if (!ctype_digit($decrypted)) {
            Log::warning('Registration blocked due to non-numeric form timestamp token.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->input('email'),
            ]);

            return [
                'field' => 'name',
                'message' => 'Your registration form expired or is invalid. Please refresh the page and try again.',
            ];
        }

        $issuedAt = (int) $decrypted;
        $elapsed = now()->timestamp - $issuedAt;
        $minSeconds = max(0, (int) config('registration_protection.min_submit_seconds', 3));
        $maxAge = max(60, (int) config('registration_protection.max_form_age_seconds', 43200));

        if ($elapsed < $minSeconds) {
            Log::warning('Registration blocked due to suspiciously fast submission.', [
                'ip' => $request->ip(),
                'elapsed_seconds' => $elapsed,
                'email' => $request->input('email'),
            ]);

            return [
                'field' => 'name',
                'message' => 'Please take a moment to fill out the form before submitting.',
            ];
        }

        if ($elapsed > $maxAge) {
            return [
                'field' => 'name',
                'message' => 'Your registration form expired. Please refresh the page and try again.',
            ];
        }

        return null;
    }
}
