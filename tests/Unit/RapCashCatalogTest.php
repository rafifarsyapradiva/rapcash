<?php

namespace Tests\Unit;

use App\Support\RapCashCatalog;
use PHPUnit\Framework\TestCase;

class RapCashCatalogTest extends TestCase
{
    public function test_format_money_formats_all_supported_currencies_and_negatives(): void
    {
        $this->assertSame('Rp 0', RapCashCatalog::formatMoney(0, 'IDR'));
        $this->assertSame('Rp 1.250.000', RapCashCatalog::formatMoney(1250000, 'IDR'));
        $this->assertSame('Rp 25.000,50', RapCashCatalog::formatMoney(25000.5, 'IDR'));
        $this->assertSame('-Rp 45.000', RapCashCatalog::formatMoney(-45000, 'IDR'));

        $this->assertSame('$1,250.00', RapCashCatalog::formatMoney(1250, 'USD'));
        $this->assertSame('-$12.50', RapCashCatalog::formatMoney(-12.5, 'USD'));
        $this->assertSame('S$500.00', RapCashCatalog::formatMoney(500, 'SGD'));
        $this->assertSame('RM 1,000.00', RapCashCatalog::formatMoney(1000, 'MYR'));
        $this->assertSame('€1.000,25', RapCashCatalog::formatMoney(1000.25, 'EUR'));
    }

    public function test_safe_hex_color_validates_hex_and_returns_uppercase_or_default(): void
    {
        $this->assertSame('#10B981', RapCashCatalog::safeHexColor('#10b981'));
        $this->assertSame('#F43F5E', RapCashCatalog::safeHexColor('#F43F5E'));
        $this->assertSame('#10B981', RapCashCatalog::safeHexColor(null));
        $this->assertSame('#64748B', RapCashCatalog::safeHexColor('not-a-color', '#64748B'));
        $this->assertSame('#10B981', RapCashCatalog::safeHexColor('#12345'));
        $this->assertSame('#10B981', RapCashCatalog::safeHexColor('javascript:alert(1)'));
    }
}
