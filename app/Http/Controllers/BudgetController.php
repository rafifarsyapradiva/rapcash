<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Http\Requests\Budgets\CopyPreviousBudgetsRequest;
use App\Http\Requests\Budgets\StoreBudgetRequest;
use App\Http\Requests\Budgets\UpdateBudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Support\BudgetProgressCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BudgetController extends Controller
{
    /**
     * Display monthly budgets and spending progress for the selected period.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        Gate::authorize('viewAny', Budget::class);

        [$month, $year] = $this->resolvePeriod(
            $request->query('month'),
            $request->query('year')
        );

        $periodDate = Carbon::createFromDate($year, $month, 1);
        $prevDate = $periodDate->copy()->subMonth();
        $nextDate = $periodDate->copy()->addMonth();

        $progress = BudgetProgressCalculator::summarizeForMonth($user, $month, $year);
        $budgetedCategoryIds = array_column($progress['items'], 'categoryId');

        $expenseCategories = Category::availableFor($user)
            ->where('type', CategoryType::Expense->value)
            ->select(['id', 'user_id', 'name', 'icon', 'color', 'is_default'])
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        $availableCategories = $expenseCategories
            ->reject(fn (Category $category): bool => in_array($category->id, $budgetedCategoryIds, true))
            ->values();

        $previousMonthCopyableCount = Budget::query()
            ->where('user_id', $user->id)
            ->where('month', (int) $prevDate->format('n'))
            ->where('year', (int) $prevDate->format('Y'))
            ->when(
                count($budgetedCategoryIds) > 0,
                fn ($query) => $query->whereNotIn('category_id', $budgetedCategoryIds)
            )
            ->count();

        return view('budgets.index', [
            'user' => $user,
            'currency' => $user->currency ?? 'IDR',
            'month' => $month,
            'year' => $year,
            'periodLabel' => $periodDate->copy()->locale('id')->translatedFormat('F Y'),
            'prevMonth' => (int) $prevDate->format('n'),
            'prevYear' => (int) $prevDate->format('Y'),
            'prevPeriodLabel' => $prevDate->copy()->locale('id')->translatedFormat('F Y'),
            'nextMonth' => (int) $nextDate->format('n'),
            'nextYear' => (int) $nextDate->format('Y'),
            'budgetItems' => $progress['items'],
            'summary' => $progress['summary'],
            'expenseCategories' => $expenseCategories,
            'availableCategories' => $availableCategories,
            'previousMonthCopyableCount' => $previousMonthCopyableCount,
        ]);
    }

    /**
     * Store a newly created monthly category budget.
     */
    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        Gate::authorize('create', Budget::class);

        $validated = $request->validated();

        $request->user()->budgets()->create([
            'category_id' => (int) $validated['category_id'],
            'amount_limit' => round((float) $validated['amount_limit'], 2),
            'month' => (int) $validated['month'],
            'year' => (int) $validated['year'],
        ]);

        return redirect()
            ->route('budgets.index', [
                'month' => (int) $validated['month'],
                'year' => (int) $validated['year'],
            ])
            ->with('success', 'Anggaran bulanan berhasil disimpan.');
    }

    /**
     * Update the monthly spending limit of an existing budget.
     */
    public function update(UpdateBudgetRequest $request, Budget $budget): RedirectResponse
    {
        Gate::authorize('update', $budget);

        $validated = $request->validated();

        $budget->update([
            'amount_limit' => round((float) $validated['amount_limit'], 2),
        ]);

        return redirect()
            ->route('budgets.index', [
                'month' => (int) ($validated['month'] ?? $budget->month),
                'year' => (int) ($validated['year'] ?? $budget->year),
            ])
            ->with('success', 'Batas anggaran berhasil diperbarui.');
    }

    /**
     * Remove the specified budget.
     */
    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        Gate::authorize('delete', $budget);

        [$month, $year] = $this->resolvePeriod(
            $request->input('month', $budget->month),
            $request->input('year', $budget->year)
        );

        $budget->delete();

        return redirect()
            ->route('budgets.index', [
                'month' => $month,
                'year' => $year,
            ])
            ->with('success', 'Anggaran berhasil dihapus.');
    }

    /**
     * Copy missing category budgets from the previous month into the target month.
     */
    public function copyPrevious(CopyPreviousBudgetsRequest $request): RedirectResponse
    {
        Gate::authorize('create', Budget::class);

        $user = $request->user();
        $validated = $request->validated();
        $targetMonth = (int) $validated['month'];
        $targetYear = (int) $validated['year'];

        $prevDate = Carbon::createFromDate($targetYear, $targetMonth, 1)->subMonth();
        $prevMonth = (int) $prevDate->format('n');
        $prevYear = (int) $prevDate->format('Y');

        $copiedCount = DB::transaction(function () use ($user, $targetMonth, $targetYear, $prevMonth, $prevYear): int {
            $existingCategoryIds = Budget::query()
                ->where('user_id', $user->id)
                ->where('month', $targetMonth)
                ->where('year', $targetYear)
                ->pluck('category_id')
                ->all();

            $sourceBudgets = Budget::query()
                ->where('user_id', $user->id)
                ->where('month', $prevMonth)
                ->where('year', $prevYear)
                ->when(
                    count($existingCategoryIds) > 0,
                    fn ($query) => $query->whereNotIn('category_id', $existingCategoryIds)
                )
                ->get(['category_id', 'amount_limit']);

            foreach ($sourceBudgets as $source) {
                $user->budgets()->create([
                    'category_id' => $source->category_id,
                    'amount_limit' => $source->amount_limit,
                    'month' => $targetMonth,
                    'year' => $targetYear,
                ]);
            }

            return $sourceBudgets->count();
        });

        $redirect = redirect()->route('budgets.index', [
            'month' => $targetMonth,
            'year' => $targetYear,
        ]);

        if ($copiedCount === 0) {
            return $redirect->with('info', 'Tidak ada anggaran baru yang perlu disalin dari bulan sebelumnya.');
        }

        return $redirect->with('success', "{$copiedCount} anggaran dari bulan sebelumnya berhasil disalin.");
    }

    /**
     * Resolve and clamp query month/year values safely.
     *
     * @return array{0: int, 1: int}
     */
    private function resolvePeriod(mixed $rawMonth, mixed $rawYear): array
    {
        $now = Carbon::now();
        $month = is_numeric($rawMonth) ? (int) $rawMonth : (int) $now->format('n');
        $year = is_numeric($rawYear) ? (int) $rawYear : (int) $now->format('Y');

        if ($month < 1 || $month > 12) {
            $month = (int) $now->format('n');
        }

        if ($year < 2000 || $year > 2100) {
            $year = (int) $now->format('Y');
        }

        return [$month, $year];
    }
}
