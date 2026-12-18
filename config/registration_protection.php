<?php

$parseDomains = static function (?string $raw): array {
    if (!$raw) {
        return [];
    }

    $parts = array_map(
        static fn (string $domain): string => strtolower(trim($domain)),
        explode(',', $raw)
    );

    return array_values(array_unique(array_filter($parts)));
};

return [
    'honeypot_field' => env('REGISTRATION_HONEYPOT_FIELD', 'website_url'),
    'timestamp_field' => '_sg_form_ts',
    'timing_enabled' => filter_var(env('REGISTRATION_TIMING_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'min_submit_seconds' => (int) env('REGISTRATION_MIN_SUBMIT_SECONDS', 3),
    'max_form_age_seconds' => (int) env('REGISTRATION_MAX_FORM_AGE_SECONDS', 43200),
    'check_email_dns' => filter_var(env('REGISTRATION_CHECK_EMAIL_DNS', true), FILTER_VALIDATE_BOOLEAN),
    'unverified_prune_hours' => (int) env('REGISTRATION_UNVERIFIED_PRUNE_HOURS', 48),

    'blocked_email_domains' => [
        'mailinator.com',
        'guerrillamail.com',
        'guerrillamail.org',
        'guerrillamail.net',
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        '10minutemail.net',
        'yopmail.com',
        'yopmail.fr',
        'yopmail.net',
        'throwawaymail.com',
        'sharklasers.com',
        'trashmail.com',
        'getnada.com',
        'dispostable.com',
        'maildrop.cc',
        'fakeinbox.com',
        'mohmal.com',
        'mailnesia.com',
        'mintemail.com',
        'burnermail.io',
        'mail.ru',
        'inbox.ru',
        'list.ru',
        'bk.ru',
        'rambler.ru',
        'yandex.ru',
    ],

    'extra_blocked_email_domains' => $parseDomains(env('REGISTRATION_BLOCKED_EMAIL_DOMAINS', '')),
    'allowed_email_domains' => $parseDomains(env('REGISTRATION_ALLOWED_EMAIL_DOMAINS', '')),
];
