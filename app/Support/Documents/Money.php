<?php

namespace App\Support\Documents;

use App\Models\ClinicDocumentSetting;
use InvalidArgumentException;

final class Money
{
    public static function toMinorUnits(mixed $value, int $decimalPlaces): int
    {
        $raw = trim((string) $value);
        if (!preg_match('/^(-?)(\d+)(?:[.,](\d+))?$/', $raw, $matches)) {
            throw new InvalidArgumentException('Montant invalide.');
        }

        $factor = 10 ** $decimalPlaces;
        $fraction = str_pad(substr($matches[3] ?? '', 0, $decimalPlaces), $decimalPlaces, '0');
        $minor = ((int) $matches[2] * $factor) + ($decimalPlaces > 0 ? (int) $fraction : 0);

        if (strlen($matches[3] ?? '') > $decimalPlaces && (int) $matches[3][$decimalPlaces] >= 5) {
            $minor++;
        }

        return ($matches[1] ?? '') === '-' ? -$minor : $minor;
    }

    public static function percentage(int $amount, mixed $rate): int
    {
        $rateBasisPoints = self::toMinorUnits($rate, 2);
        $numerator = $amount * $rateBasisPoints;

        return intdiv($numerator + 5000, 10000);
    }

    public static function multiplyByDecimalQuantity(mixed $unitPrice, mixed $quantity, int $decimalPlaces): int
    {
        $unitMinor = self::toMinorUnits($unitPrice, $decimalPlaces);
        $quantityHundredths = self::toMinorUnits($quantity, 2);
        $product = $unitMinor * $quantityHundredths;

        return intdiv($product + 50, 100);
    }

    public static function fromMinorUnits(int $minor, int $decimalPlaces): string
    {
        $factor = 10 ** $decimalPlaces;
        $whole = intdiv(abs($minor), $factor);
        $fraction = $decimalPlaces > 0
            ? '.' . str_pad((string) (abs($minor) % $factor), $decimalPlaces, '0', STR_PAD_LEFT)
            : '';

        return ($minor < 0 ? '-' : '') . $whole . $fraction;
    }

    public static function format(mixed $amount, ClinicDocumentSetting $settings): string
    {
        return self::formatMinor(
            self::toMinorUnits($amount, $settings->currency_decimal_places),
            $settings
        );
    }

    public static function formatMinor(int $minor, ClinicDocumentSetting $settings): string
    {
        $decimalPlaces = $settings->currency_decimal_places;
        $factor = 10 ** $decimalPlaces;
        $whole = intdiv(abs($minor), $factor);
        $formatted = number_format($whole, 0, ',', "\u{00A0}");

        if ($decimalPlaces > 0) {
            $fraction = str_pad((string) (abs($minor) % $factor), $decimalPlaces, '0', STR_PAD_LEFT);
            $formatted .= ',' . $fraction;
        }

        if ($minor < 0) {
            $formatted = '-' . $formatted;
        }

        return $formatted . ' ' . $settings->currency_label;
    }
}
