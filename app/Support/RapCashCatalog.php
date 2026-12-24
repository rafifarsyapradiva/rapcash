<?php

namespace App\Support;

class RapCashCatalog
{
    /**
     * Curated icons for wallets (key => Indonesian label).
     *
     * @var array<string, string>
     */
    public const WALLET_ICONS = [
        'wallet' => 'Dompet',
        'landmark' => 'Bank',
        'smartphone' => 'E-Wallet',
        'credit-card' => 'Kartu',
        'coins' => 'Uang Koin',
        'piggy-bank' => 'Tabungan',
        'banknotes' => 'Uang Kertas',
        'briefcase' => 'Usaha',
    ];

    /**
     * Curated icons for categories, including all DefaultCategorySeeder icons.
     *
     * @var array<string, string>
     */
    public const CATEGORY_ICONS = [
        'utensils' => 'Makan & Minum',
        'car' => 'Transportasi',
        'shopping-bag' => 'Belanja',
        'receipt' => 'Tagihan',
        'film' => 'Hiburan',
        'heart-pulse' => 'Kesehatan',
        'academic-cap' => 'Pendidikan',
        'banknotes' => 'Gaji / Tunai',
        'gift' => 'Bonus / Hadiah',
        'briefcase' => 'Usaha / Kerja',
        'wallet' => 'Uang Saku',
        'home' => 'Rumah',
        'coffee' => 'Kopi / Nongkrong',
        'gamepad' => 'Game & Hobi',
        'plane' => 'Liburan',
        'shirt' => 'Pakaian',
        'wrench' => 'Perawatan',
        'sparkles' => 'Gaya Hidup',
        'tag' => 'Umum',
        'plus-circle' => 'Pemasukan Lain',
        'ellipsis-horizontal-circle' => 'Lainnya',
    ];

    /**
     * Harmonious Material You color palette for wallets and categories.
     *
     * @var array<string, string>
     */
    public const COLOR_PALETTE = [
        '#10B981' => 'Emerald',
        '#059669' => 'Emerald Tua',
        '#14B8A6' => 'Teal',
        '#0EA5E9' => 'Biru Langit',
        '#3B82F6' => 'Biru',
        '#6366F1' => 'Indigo',
        '#8B5CF6' => 'Ungu',
        '#EC4899' => 'Merah Muda',
        '#F43F5E' => 'Rose',
        '#F97316' => 'Oranye',
        '#F59E0B' => 'Amber',
        '#64748B' => 'Slate',
    ];

    /**
     * Format a monetary amount according to the user's currency code.
     */
    public static function formatMoney(float|int|string $amount, string $currency = 'IDR'): string
    {
        $numeric = (float) $amount;
        $isNegative = $numeric < 0;
        $absolute = abs($numeric);
        $hasFraction = abs($absolute - round($absolute)) > 0.004;

        $formatted = match ($currency) {
            'IDR' => 'Rp '.number_format($absolute, $hasFraction ? 2 : 0, ',', '.'),
            'USD' => '$'.number_format($absolute, 2, '.', ','),
            'SGD' => 'S$'.number_format($absolute, 2, '.', ','),
            'MYR' => 'RM '.number_format($absolute, 2, '.', ','),
            'EUR' => '€'.number_format($absolute, 2, ',', '.'),
            default => $currency.' '.number_format($absolute, $hasFraction ? 2 : 0, ',', '.'),
        };

        return $isNegative ? '-'.$formatted : $formatted;
    }

    /**
     * Return a validated hex color from the palette or safe regex fallback.
     */
    public static function safeHexColor(?string $color, string $default = '#10B981'): string
    {
        if (is_string($color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1) {
            return strtoupper($color);
        }

        return $default;
    }
}
