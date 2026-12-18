<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidPersonName implements Rule
{
    public const ERROR_MESSAGE = 'Please enter a valid full name using letters only (no links, numbers, or special symbols).';

    public function passes($attribute, $value): bool
    {
        return self::isValid($value);
    }

    public function message(): string
    {
        return self::ERROR_MESSAGE;
    }

    public static function isValid(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $normalized = preg_replace('/\s+/u', ' ', trim($value));
        if ($normalized === null || $normalized === '') {
            return false;
        }

        $length = mb_strlen($normalized, 'UTF-8');
        if ($length < 2 || $length > 80) {
            return false;
        }

        $words = preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($words) || count($words) > 6) {
            return false;
        }

        if (preg_match('/(https?:\/\/|www\.|:\/\/|\.[a-zA-Z]{2,}|@|\$|[*+=<>\/\\\\?\[\]{}])/u', $normalized)) {
            return false;
        }

        if (!preg_match('/^[\p{L}\p{M}](?:[\p{L}\p{M}\s\'\-\.]*[\p{L}\p{M}\.])?$/u', $normalized)) {
            return false;
        }

        if (preg_match('/(\.\.|--|\'\'|\s[\'\-\.]\s)/u', $normalized)) {
            return false;
        }

        return true;
    }
}
