<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Support\BudgetProgressCalculator;
use App\Support\RapCashCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the financial overview dashboard with aggregated metrics, charts, and recent activity.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $currency = $user->currency ?? 'IDR';

        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $wallets = $user->wallets()
            ->select(['id', 'user_id', 'name', 'type', 'balance', 'icon', 'color'])
            ->orderBy('type')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        $totalBalance = (float) $wallets->sum(fn (Wallet $wallet): float => (float) $wallet->balance);

        $monthlyRow = Transaction::query()
            ->toBase()
            ->where('user_id', $user->id)
            ->whereDate('transaction_date', '>=', $monthStart->toDateString())
            ->whereDate('transaction_date', '<=', $monthEnd->toDateString())
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as income_total, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as expense_total',
                [
                    TransactionType::Income->value,
                    TransactionType::Expense->value,
                ]
            )
            ->first();

        $monthlyIncome = round((float) ($monthlyRow->income_total ?? 0), 2);
        $monthlyExpense = round((float) ($monthlyRow->expense_total ?? 0), 2);

        $cashflowSeries = $this->buildCashflowSeries($user->id, $today, $monthEnd);
        $expenseByCategory = $this->buildExpenseByCategory($user->id, $monthStart, $monthEnd);
        $budgetOverview = BudgetProgressCalculator::summarizeForMonth(
            $user,
            (int) $now->format('n'),
            (int) $now->format('Y')
        );

        $recentTransactions = Transaction::query()
            ->where('user_id', $user->id)
            ->with(['wallet', 'targetWallet', 'category'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $categories = Category::availableFor($user)
            ->select(['id', 'user_id', 'name', 'type', 'icon', 'color', 'is_default'])
            ->orderBy('type')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('dashboard', [
            'user' => $user,
            'currency' => $currency,
            'currentMonthLabel' => $now->copy()->locale('id')->translatedFormat('F Y'),
            'wallets' => $wallets,
            'categories' => $categories,
            'totalBalance' => round($totalBalance, 2),
            'monthlySummary' => [
                'income' => $monthlyIncome,
                'expense' => $monthlyExpense,
                'net' => round($monthlyIncome - $monthlyExpense, 2),
            ],
            'cashflowSeries' => $cashflowSeries,
            'expenseByCategory' => $expenseByCategory,
            'budgetOverview' => $budgetOverview,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    /**
     * Build weekly (last 7 days) and monthly (last 6 months) cashflow series from one portable query.
     *
     * @return array{
     *     weekly: array{labels: list<string>, tooltips: list<string>, income: list<float>, expense: list<float>, hasData: bool},
     *     monthly: array{labels: list<string>, tooltips: list<string>, income: list<float>, expense: list<float>, hasData: bool}
     * }
     */
    private function buildCashflowSeries(int $userId, Carbon $today, Carbon $monthEnd): array
    {
        $weekStart = $today->copy()->subDays(6);
        $sixMonthsStart = $today->copy()->startOfMonth()->subMonths(5);
        $queryStart = $weekStart->lt($sixMonthsStart) ? $weekStart : $sixMonthsStart;
        $queryEnd = $today->gt($monthEnd) ? $today : $monthEnd;

        $dailyRows = Transaction::query()
            ->toBase()
            ->where('user_id', $userId)
            ->whereIn('type', [TransactionType::Income->value, TransactionType::Expense->value])
            ->whereDate('transaction_date', '>=', $queryStart->toDateString())
            ->whereDate('transaction_date', '<=', $queryEnd->toDateString())
            ->groupBy('transaction_date')
            ->selectRaw(
                'transaction_date, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as income_total, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as expense_total',
                [
                    TransactionType::Income->value,
                    TransactionType::Expense->value,
                ]
            )
            ->get();

        $dailyTotals = [];
        $monthlyTotals = [];

        foreach ($dailyRows as $row) {
            $dateKey = substr((string) $row->transaction_date, 0, 10);
            $monthKey = substr($dateKey, 0, 7);
            $income = (float) $row->income_total;
            $expense = (float) $row->expense_total;

            $dailyTotals[$dateKey]['income'] = ($dailyTotals[$dateKey]['income'] ?? 0.0) + $income;
            $dailyTotals[$dateKey]['expense'] = ($dailyTotals[$dateKey]['expense'] ?? 0.0) + $expense;

            $monthlyTotals[$monthKey]['income'] = ($monthlyTotals[$monthKey]['income'] ?? 0.0) + $income;
            $monthlyTotals[$monthKey]['expense'] = ($monthlyTotals[$monthKey]['expense'] ?? 0.0) + $expense;
        }

        $weeklyLabels = [];
        $weeklyTooltips = [];
        $weeklyIncome = [];
        $weeklyExpense = [];
        $weeklyHasData = false;

        for ($offset = 0; $offset < 7; $offset++) {
            $day = $weekStart->copy()->addDays($offset)->locale('id');
            $dateKey = $day->toDateString();
            $income = round($dailyTotals[$dateKey]['income'] ?? 0.0, 2);
            $expense = round($dailyTotals[$dateKey]['expense'] ?? 0.0, 2);

            if ($income > 0 || $expense > 0) {
                $weeklyHasData = true;
            }

            $weeklyLabels[] = $day->translatedFormat('D');
            $weeklyTooltips[] = $day->translatedFormat('l, d M Y');
            $weeklyIncome[] = $income;
            $weeklyExpense[] = $expense;
        }

        $monthlyLabels = [];
        $monthlyTooltips = [];
        $monthlyIncome = [];
        $monthlyExpense = [];
        $monthlyHasData = false;

        for ($offset = 0; $offset < 6; $offset++) {
            $month = $sixMonthsStart->copy()->addMonths($offset)->locale('id');
            $monthKey = $month->format('Y-m');
            $income = round($monthlyTotals[$monthKey]['income'] ?? 0.0, 2);
            $expense = round($monthlyTotals[$monthKey]['expense'] ?? 0.0, 2);

            if ($income > 0 || $expense > 0) {
                $monthlyHasData = true;
            }

            $monthlyLabels[] = $month->translatedFormat('M');
            $monthlyTooltips[] = $month->translatedFormat('F Y');
            $monthlyIncome[] = $income;
            $monthlyExpense[] = $expense;
        }

        return [
            'weekly' => [
                'labels' => $weeklyLabels,
                'tooltips' => $weeklyTooltips,
                'income' => $weeklyIncome,
                'expense' => $weeklyExpense,
                'hasData' => $weeklyHasData,
            ],
            'monthly' => [
                'labels' => $monthlyLabels,
                'tooltips' => $monthlyTooltips,
                'income' => $monthlyIncome,
                'expense' => $monthlyExpense,
                'hasData' => $monthlyHasData,
            ],
        ];
    }

    /**
     * Aggregate current month expenses per category for the donut breakdown.
     *
     * @return list<array{id: ?int, name: string, color: string, icon: string, amount: float, percentage: float}>
     */
    private function buildExpenseByCategory(int $userId, Carbon $monthStart, Carbon $monthEnd): array
    {
        $rows = Transaction::query()
            ->toBase()
            ->where('transactions.user_id', $userId)
            ->where('transactions.type', TransactionType::Expense->value)
            ->whereDate('transactions.transaction_date', '>=', $monthStart->toDateString())
            ->whereDate('transactions.transaction_date', '<=', $monthEnd->toDateString())
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->groupBy('transactions.category_id', 'categories.name', 'categories.color', 'categories.icon')
            ->selectRaw(
                'transactions.category_id, '.
                'categories.name as category_name, '.
                'categories.color as category_color, '.
                'categories.icon as category_icon, '.
                'COALESCE(SUM(transactions.amount), 0) as total_amount'
            )
            ->orderByDesc('total_amount')
            ->get();

        $totalExpense = (float) $rows->sum(fn (object $row): float => (float) $row->total_amount);

        if ($totalExpense <= 0) {
            return [];
        }

        $items = $rows
            ->map(function (object $row) use ($totalExpense): array {
                $amount = round((float) $row->total_amount, 2);

                return [
                    'id' => $row->category_id !== null ? (int) $row->category_id : null,
                    'name' => $row->category_name ?: 'Tanpa Kategori',
                    'color' => RapCashCatalog::safeHexColor($row->category_color, '#64748B'),
                    'icon' => $row->category_icon ?: 'tag',
                    'amount' => $amount,
                    'percentage' => round(($amount / $totalExpense) * 100, 1),
                ];
            })
            ->filter(fn (array $item): bool => $item['amount'] > 0)
            ->values();

        if ($items->count() <= 6) {
            return $items->all();
        }

        $topItems = $items->take(5);
        $otherAmount = round((float) $items->slice(5)->sum('amount'), 2);
        $otherPercentage = round(($otherAmount / $totalExpense) * 100, 1);

        $topItems->push([
            'id' => null,
            'name' => 'Kategori Lainnya',
            'color' => '#64748B',
            'icon' => 'ellipsis-horizontal-circle',
            'amount' => $otherAmount,
            'percentage' => $otherPercentage,
        ]);

        return $topItems->values()->all();
    }
}
