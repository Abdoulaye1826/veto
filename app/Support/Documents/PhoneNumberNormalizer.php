<?php

namespace App\Support\Documents;

final class PhoneNumberNormalizer
{
    public static function toWhatsApp(?string $phone, string $countryCallingCode): ?string
    {
        $raw = trim((string) $phone);
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($raw, '+')) {
            return strlen($digits) >= 8 && strlen($digits) <= 15 ? $digits : null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
            return strlen($digits) >= 8 && strlen($digits) <= 15 ? $digits : null;
        }

        $countryCallingCode = preg_replace('/\D+/', '', $countryCallingCode) ?? '';
        if ($countryCallingCode !== '' && str_starts_with($digits, $countryCallingCode)) {
            return strlen($digits) >= 8 && strlen($digits) <= 15 ? $digits : null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        $normalized = $countryCallingCode . $digits;

        return strlen($normalized) >= 8 && strlen($normalized) <= 15 ? $normalized : null;
    }
}
