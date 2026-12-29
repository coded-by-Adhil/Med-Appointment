<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Closure;

/**
 * Checks of a typed card. There is no payment gateway yet: nothing is charged.
 */
class CardDetails
{
    /** @return array<string, mixed> */
    public static function rules(): array
    {
        return [
            'card_holder' => ['required', 'string', 'max:100'],
            'card_number' => ['required', 'string', function (string $attribute, mixed $value, Closure $fail) {
                if (! self::passesLuhn(self::digits((string) $value))) {
                    $fail('Please enter a valid card number.');
                }
            }],
            'expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/', function (string $attribute, mixed $value, Closure $fail) {
                [$month, $year] = explode('/', $value);

                if (CarbonImmutable::create(2000 + (int) $year, (int) $month)->endOfMonth()->isPast()) {
                    $fail('This card has expired.');
                }
            }],
            'cvv' => ['required', 'regex:/^\d{3,4}$/'],
        ];
    }

    public static function digits(string $number): string
    {
        return preg_replace('/[ \-]/', '', $number);
    }

    public static function brand(string $digits): string
    {
        return match (true) {
            str_starts_with($digits, '4') => 'Visa',
            (bool) preg_match('/^(5[1-5]|2[2-7])/', $digits) => 'Mastercard',
            (bool) preg_match('/^3[47]/', $digits) => 'Amex',
            (bool) preg_match('/^(60|65|81|82)/', $digits) => 'RuPay',
            default => 'Card',
        };
    }

    private static function passesLuhn(string $digits): bool
    {
        if (! preg_match('/^\d{13,19}$/', $digits) || trim($digits, '0') === '') {
            return false;
        }

        $sum = 0;

        foreach (str_split(strrev($digits)) as $i => $digit) {
            $value = (int) $digit * ($i % 2 ? 2 : 1);
            $sum += $value > 9 ? $value - 9 : $value;
        }

        return $sum % 10 === 0;
    }
}
