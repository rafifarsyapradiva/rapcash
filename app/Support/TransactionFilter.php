<?php

namespace App\Support;

use App\Enums\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionFilter
{
    /**
     * Extract and normalize query filters for transaction listing and CSV export.
     *
     * @return array{
     *     search: string,
     *     type: string,
     *     wallet_id: ?int,
     *     category_id: ?int,
     *     date_preset: string,
     *     date_from: string,
     *     date_to: string,
     *     resolved_from: ?string,
     *     resolved_to: ?string,
     *     has_active: bool
     * }
     */
    public static function fromRequest(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $rawType = (string) $request->query('type', 'all');
        $allowedTypes = array_map(static fn (TransactionType $case): string => $case->value, TransactionType::cases());
        $type = in_array($rawType, $allowedTypes, true) ? $rawType : 'all';

        $walletId = $request->filled('wallet_id') && is_numeric($request->query('wallet_id'))
            ? (int) $request->query('wallet_id')
            : null;
        $categoryId = $request->filled('category_id') && is_numeric($request->query('category_id'))
            ? (int) $request->query('category_id')
            : null;

        $dateFrom = self::parseDateOrNull($request->query('date_from'));
        $dateTo = self::parseDateOrNull($request->query('date_to'));

        $rawPreset = (string) $request->query('date_preset', '');
        $allowedPresets = ['all', 'today', 'week', 'month', 'custom'];

        if (in_array($rawPreset, $allowedPresets, true)) {
            $datePreset = $rawPreset;
        } elseif ($dateFrom !== null || $dateTo !== null) {
            $datePreset = 'custom';
        } else {
            $datePreset = 'all';
        }

        [$resolvedFrom, $resolvedTo] = match ($datePreset) {
            'today' => [now()->toDateString(), now()->toDateString()],
            'week' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'custom' => [$dateFrom, $dateTo],
            default => [null, null],
        };

        if ($resolvedFrom !== null && $resolvedTo !== null && $resolvedFrom > $resolvedTo) {
            [$resolvedFrom, $resolvedTo] = [$resolvedTo, $resolvedFrom];
        }

        $hasActive = $search !== ''
            || $type !== 'all'
            || $walletId !== null
            || $categoryId !== null
            || $datePreset !== 'all';

        return [
            'search' => $search,
            'type' => $type,
            'wallet_id' => $walletId,
            'category_id' => $categoryId,
            'date_preset' => $datePreset,
            'date_from' => $dateFrom ?? ($datePreset === 'custom' && $resolvedFrom ? $resolvedFrom : ''),
            'date_to' => $dateTo ?? ($datePreset === 'custom' && $resolvedTo ? $resolvedTo : ''),
            'resolved_from' => $resolvedFrom,
            'resolved_to' => $resolvedTo,
            'has_active' => $hasActive,
        ];
    }

    /**
     * Build clean query parameters from active filters to forward to CSV export links.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, int|string>
     */
    public static function toQueryParameters(array $filters): array
    {
        $params = [];

        if (($filters['search'] ?? '') !== '') {
            $params['search'] = (string) $filters['search'];
        }

        if (($filters['type'] ?? 'all') !== 'all') {
            $params['type'] = (string) $filters['type'];
        }

        if (($filters['wallet_id'] ?? null) !== null) {
            $params['wallet_id'] = (int) $filters['wallet_id'];
        }

        if (($filters['category_id'] ?? null) !== null) {
            $params['category_id'] = (int) $filters['category_id'];
        }

        $datePreset = (string) ($filters['date_preset'] ?? 'all');
        if ($datePreset !== 'all') {
            $params['date_preset'] = $datePreset;

            if ($datePreset === 'custom') {
                if (($filters['date_from'] ?? '') !== '') {
                    $params['date_from'] = (string) $filters['date_from'];
                }
                if (($filters['date_to'] ?? '') !== '') {
                    $params['date_to'] = (string) $filters['date_to'];
                }
            }
        }

        return $params;
    }

    private static function parseDateOrNull(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('!Y-m-d', trim($value))?->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
