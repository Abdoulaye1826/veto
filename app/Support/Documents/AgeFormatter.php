<?php

namespace App\Support\Documents;

use Carbon\CarbonInterface;

final class AgeFormatter
{
    public static function format(?CarbonInterface $birthDate, ?CarbonInterface $now = null): ?string
    {
        if (!$birthDate) {
            return null;
        }

        $today = ($now ?? now())->copy()->startOfDay();
        $birth = $birthDate->copy()->startOfDay();
        if ($birth->greaterThan($today)) {
            return null;
        }

        $days = (int) $birth->diffInDays($today);

        if ($days < 30) {
            return $days . ' jour' . ($days === 1 ? '' : 's');
        }

        $months = (int) $birth->diffInMonths($today);
        if ($months < 24) {
            return $months . ' mois';
        }

        $years = intdiv($months, 12);
        $remainingMonths = $months % 12;

        return $years . ' an' . ($years === 1 ? '' : 's')
            . ($remainingMonths > 0 ? ' ' . $remainingMonths . ' mois' : '');
    }
}
