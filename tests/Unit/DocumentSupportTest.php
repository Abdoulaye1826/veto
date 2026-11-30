<?php

namespace Tests\Unit;

use App\Models\ClinicDocumentSetting;
use App\Support\Documents\AgeFormatter;
use App\Support\Documents\DocumentLabels;
use App\Support\Documents\Money;
use App\Support\Documents\PhoneNumberNormalizer;
use Carbon\Carbon;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class DocumentSupportTest extends TestCase
{
    public function test_money_uses_minor_units_and_rounds_fractional_quantities(): void
    {
        self::assertSame(1235, Money::toMinorUnits('12.345', 2));
        self::assertSame(100000, Money::toMinorUnits('999.995', 2));
        self::assertSame(250, Money::multiplyByDecimalQuantity('1000', '0.25', 0));
        self::assertSame(18, Money::percentage(101, '18'));
    }

    public function test_money_rejects_non_numeric_amounts(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::toMinorUnits('12 FCFA', 0);
    }

    public function test_money_formats_with_the_configured_currency_precision(): void
    {
        $settings = new ClinicDocumentSetting([
            'currency_label' => 'EUR',
            'currency_decimal_places' => 2,
        ]);

        self::assertSame('1 234,50 EUR', Money::format('1234.5', $settings));
    }

    public function test_age_formatter_uses_the_supplied_reference_date(): void
    {
        $today = Carbon::parse('2026-11-30');

        self::assertSame('12 jours', AgeFormatter::format(Carbon::parse('2026-11-18'), $today));
        self::assertSame('8 mois', AgeFormatter::format(Carbon::parse('2026-03-30'), $today));
        self::assertSame('3 ans 2 mois', AgeFormatter::format(Carbon::parse('2023-09-30'), $today));
        self::assertNull(AgeFormatter::format(Carbon::parse('2026-12-01'), $today));
    }

    public function test_phone_number_normalizer_handles_local_and_international_numbers(): void
    {
        self::assertSame('221774656629', PhoneNumberNormalizer::toWhatsApp('77 465 66 29', '221'));
        self::assertSame('221774656629', PhoneNumberNormalizer::toWhatsApp('+221 77 465 66 29', '221'));
        self::assertSame('221774656629', PhoneNumberNormalizer::toWhatsApp('00221 77 465 66 29', '221'));
        self::assertNull(PhoneNumberNormalizer::toWhatsApp('abc', '221'));
    }

    public function test_document_labels_use_human_readable_fallbacks(): void
    {
        self::assertSame('Wave', DocumentLabels::paymentMode('wave'));
        self::assertSame('PAYÉE', DocumentLabels::invoiceStatus('payee'));
        self::assertSame('Non renseigné', DocumentLabels::paymentMode(null));
    }
}
