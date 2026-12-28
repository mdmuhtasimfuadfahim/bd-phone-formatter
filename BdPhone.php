<?php

declare(strict_types=1);

/**
 * Validates and formats Bangladeshi mobile numbers.
 *
 * Accepts the ways people usually type a number (01712345678,
 * +880 1712-345678, 8801712345678) and turns them into one format.
 */
final class BdPhone
{
    /** National format: 01, an operator digit from 3 to 9, then 8 digits. */
    private const NATIONAL_PATTERN = '/^01[3-9][0-9]{8}$/D';

    /** Operator that each prefix was first issued to. */
    private const OPERATORS = [
        '013' => 'Grameenphone',
        '014' => 'Banglalink',
        '015' => 'Teletalk',
        '016' => 'Airtel',
        '017' => 'Grameenphone',
        '018' => 'Robi',
        '019' => 'Banglalink',
    ];

    /**
     * Returns the 11-digit national number, or null when the input is not
     * a valid Bangladeshi mobile number.
     */
    public static function normalize(string $input): ?string
    {
        // Drop the separators people type: spaces, dots, hyphens, brackets.
        $number = str_replace([' ', '.', '-', '(', ')'], '', $input);

        // Drop the country code but keep the leading zero: +8801... -> 01...
        $number = preg_replace('/^(?:\+|00)?88(?=01)/', '', $number);

        return preg_match(self::NATIONAL_PATTERN, $number) === 1 ? $number : null;
    }

    public static function isValid(string $input): bool
    {
        return self::normalize($input) !== null;
    }

    /**
     * Returns the number in E.164 format (+8801XXXXXXXXX), ready for an SMS
     * gateway, or null when the input is not valid.
     */
    public static function toInternational(string $input): ?string
    {
        $number = self::normalize($input);

        return $number === null ? null : '+88' . $number;
    }

    /**
     * Returns the operator the number was first issued by, or null when the
     * input is not valid.
     *
     * Subscribers can switch operator and keep their number, so this is not
     * proof of the operator that serves the number today.
     */
    public static function originalOperator(string $input): ?string
    {
        $number = self::normalize($input);

        return $number === null ? null : self::OPERATORS[substr($number, 0, 3)];
    }
}
