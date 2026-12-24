<?php

namespace App\Support;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class BudgetProgressCalculator
{
    public const WARNING_THRESHOLD = 80.0;

    /**
     * Summarize all budgets and monthly spending for the given user and period.
     *
     * @param  array<int, float>|null  $precomputedSpentByCategory
     * @return array{
     *     items: list<array{
     *         id: int,
     *         categoryId: int,
     *         categoryName: string,
     *         categoryIcon: string,
     *         categoryColor: string,
     *         month: int,
     *         year: int,
     *         limit: float,
     *         spent: float,
     *         remaining: float,
     *         overAmount: float,
     *         percentage: float,
     *         progressWidth: float,
     *         status: string,
     *         statusLabel: string
     *     }>,
     *     summary: array{
     *         count: int,
     *         totalLimit: float,
     *         totalSpent: float,
     *         totalRemaining: float,
     *         overallPercentage: float,
     *         warningCount: int,
     *         exceededCount: int,
     *         safeCount: int
     *     }
     * }
     */
    public static function summarizeForMonth(
        User $user,
        int $month,
        int $year,
        ?array $precomputedSpentByCategory = null
    ): array {
        $budgets = Budget::query()
            ->where('user_id', $user->id)
            ->where('month', $month)
            ->where('year', $year)
            ->with(['category:id,name,icon,color'])
            ->orderByDesc('amount_limit')
            ->orderBy('id')
            ->get();

        if ($budgets->isEmpty()) {
            return [
                'items' => [],
                'summary' => [
                    'count' => 0,
                    'totalLimit' => 0.0,
                    'totalSpent' => 0.0,
                    'totalRemaining' => 0.0,
                    'overallPercentage' => 0.0,
                    'warningCount' => 0,
                    'exceededCount' => 0,
                    'safeCount' => 0,
                ],
            ];
        }

        $spentByCategory = $precomputedSpentByCategory ?? self::aggregateMonthlyExpensesByCategory($user->id, $month, $year);

        $items = $budgets->map(function (Budget $budget) use ($spentByCategory): array {
            $limit = round((float) $budget->amount_limit, 2);
            $spent = round((float) ($spentByCategory[$budget->category_id] ?? 0.0), 2);

            return self::formatBudgetItem($budget, $limit, $spent);
        })->sortByDesc('percentage')->values();

        $totalLimit = round((float) $items->sum('limit'), 2);
        $totalSpent = round((float) $items->sum('spent'), 2);
        $overallPercentage = $totalLimit > 0 ? round(($totalSpent / $totalLimit) * 100, 1) : 0.0;

        return [
            'items' => $items->all(),
            'summary' => [
                'count' => $items->count(),
                'totalLimit' => $totalLimit,
                'totalSpent' => $totalSpent,
                'totalRemaining' => round($totalLimit - $totalSpent, 2),
                'overallPercentage' => $overallPercentage,
                'warningCount' => $items->where('status', 'warning')->count(),
                'exceededCount' => $items->where('status', 'exceeded')->count(),
                'safeCount' => $items->where('status', 'safe')->count(),
            ],
        ];
    }

    /**
     * Evaluate whether a category's monthly budget reached or exceeded the alert threshold after a transaction.
     */
    public static function evaluateCategoryAlert(User $user, int $categoryId, CarbonInterface|string $transactionDate): ?string
    {
        $date = $transactionDate instanceof CarbonInterface
            ? $transactionDate->copy()
            : Carbon::parse($transactionDate);

        $month = (int) $date->format('n');
        $year = (int) $date->format('Y');

        $budget = Budget::query()
            ->where('user_id', $user->id)
            ->where('category_id', $categoryId)
            ->where('month', $month)
            ->where('year', $year)
            ->with('category:id,name')
            ->first();

        if (! $budget) {
            return null;
        }

        $limit = round((float) $budget->amount_limit, 2);
        if ($limit <= 0) {
            return null;
        }

        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $periodEnd = $periodStart->copy()->endOfMonth();

        $spent = (float) Transaction::query()
            ->toBase()
            ->where('user_id', $user->id)
            ->where('type', TransactionType::Expense->value)
            ->where('category_id', $categoryId)
            ->whereDate('transaction_date', '>=', $periodStart->toDateString())
            ->whereDate('transaction_date', '<=', $periodEnd->toDateString())
            ->sum('amount');

        $percentage = round(($spent / $limit) * 100, 1);

        if ($percentage < self::WARNING_THRESHOLD) {
            return null;
        }

        $categoryName = $budget->category?->name ?? 'Kategori ini';
        $formattedPct = number_format($percentage, 1, ',', '.').'%';

        if ($percentage > 100) {
            return "Pengeluaran {$categoryName} telah melebihi batas anggaran ({$formattedPct}).";
        }

        return "Anggaran {$categoryName} sudah mencapai {$formattedPct} dari batas bulan ini.";
    }

    /**
     * Query total expense per category for a given month and year in a single grouped query.
     *
     * @return array<int, float>
     */
    public static function aggregateMonthlyExpensesByCategory(int $userId, int $month, int $year): array
    {
        $monthStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        return Transaction::query()
            ->toBase()
            ->where('user_id', $userId)
            ->where('type', TransactionType::Expense->value)
            ->whereNotNull('category_id')
            ->whereDate('transaction_date', '>=', $monthStart->toDateString())
            ->whereDate('transaction_date', '<=', $monthEnd->toDateString())
            ->groupBy('category_id')
            ->selectRaw('category_id, COALESCE(SUM(amount), 0) as total_amount')
            ->get()
            ->mapWithKeys(fn (object $row): array => [
                (int) $row->category_id => round((float) $row->total_amount, 2),
            ])
            ->all();
    }

    /**
     * Format a single budget entry with progress status and remaining/over amounts.
     *
     * @return array{
     *     id: int,
     *     categoryId: int,
     *     categoryName: string,
     *     categoryIcon: string,
     *     categoryColor: string,
     *     month: int,
     *     year: int,
     *     limit: float,
     *     spent: float,
     *     remaining: float,
     *     overAmount: float,
     *     percentage: float,
     *     progressWidth: float,
     *     status: string,
     *     statusLabel: string
     * }
     */
    private static function formatBudgetItem(Budget $budget, float $limit, float $spent): array
    {
        $percentage = $limit > 0 ? round(($spent / $limit) * 100, 1) : 0.0;
        $remaining = round(max(0.0, $limit - $spent), 2);
        $overAmount = round(max(0.0, $spent - $limit), 2);

        if ($percentage > 100) {
            $status = 'exceeded';
            $statusLabel = 'Melebihi Batas';
        } elseif ($percentage >= self::WARNING_THRESHOLD) {
            $status = 'warning';
            $statusLabel = $percentage >= 100 ? 'Tepat di Batas' : 'Mendekati Batas';
        } else {
            $status = 'safe';
            $statusLabel = 'Aman';
        }

        return [
            'id' => $budget->id,
            'categoryId' => $budget->category_id,
            'categoryName' => $budget->category?->name ?? 'Tanpa Kategori',
            'categoryIcon' => $budget->category?->icon ?: 'tag',
            'categoryColor' => RapCashCatalog::safeHexColor($budget->category?->color, '#10B981'),
            'month' => (int) $budget->month,
            'year' => (int) $budget->year,
            'limit' => $limit,
            'spent' => $spent,
            'remaining' => $remaining,
            'overAmount' => $overAmount,
            'percentage' => $percentage,
            'progressWidth' => min(100.0, max(0.0, $percentage)),
            'status' => $status,
            'statusLabel' => $statusLabel,
        ];
    }
}
