<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NotBlockedEmailDomain implements Rule
{
    public function passes($attribute, $value): bool
    {
        if (!is_string($value) || !str_contains($value, '@')) {
            return true;
        }

        $parts = explode('@', strtolower(trim($value)));
        $domain = end($parts);

        if (!is_string($domain) || $domain === '') {
            return true;
        }

        $blocked = array_map(
            static fn ($d): string => strtolower(trim((string) $d)),
            array_merge(
                (array) config('registration_protection.blocked_email_domains', []),
                (array) config('registration_protection.extra_blocked_email_domains', [])
            )
        );

        $allowed = array_map(
            static fn ($d): string => strtolower(trim((string) $d)),
            (array) config('registration_protection.allowed_email_domains', [])
        );

        $effectiveBlocked = array_values(array_diff(array_filter(array_unique($blocked)), $allowed));

        foreach ($effectiveBlocked as $blockedDomain) {
            if ($domain === $blockedDomain || str_ends_with($domain, '.' . $blockedDomain)) {
                return false;
            }
        }

        return true;
    }

    public function message(): string
    {
        return 'Registrations from this email provider are not permitted. Please use a valid personal or school email address.';
    }
}
