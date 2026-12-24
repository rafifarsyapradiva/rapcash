<?php

namespace App\Http\Controllers;

use App\Actions\Transactions\DeleteTransaction;
use App\Actions\Transactions\RecordTransaction;
use App\Actions\Transactions\UpdateTransaction;
use App\Enums\TransactionType;
use App\Http\Requests\Transactions\StoreTransactionRequest;
use App\Http\Requests\Transactions\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Support\BudgetProgressCalculator;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Display the paginated transaction ledger with search, filters, and summary totals.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        Gate::authorize('viewAny', Transaction::class);

        $filters = $this->extractFilters($request);

        $baseQuery = Transaction::query()->where('user_id', $user->id);

        if ($filters['search'] !== '') {
            $escaped = addcslashes($filters['search'], '%_\\');
            $baseQuery->where('note', 'like', "%{$escaped}%");
        }

        if ($filters['type'] !== 'all') {
            $baseQuery->where('type', $filters['type']);
        }

        if ($filters['wallet_id'] !== null) {
            $walletId = $filters['wallet_id'];
            $baseQuery->where(function (Builder $query) use ($walletId): void {
                $query->where('wallet_id', $walletId)
                    ->orWhere('target_wallet_id', $walletId);
            });
        }

        if ($filters['category_id'] !== null) {
            $baseQuery->where('category_id', $filters['category_id']);
        }

        if ($filters['resolved_from'] !== null) {
            $baseQuery->whereDate('transaction_date', '>=', $filters['resolved_from']);
        }

        if ($filters['resolved_to'] !== null) {
            $baseQuery->whereDate('transaction_date', '<=', $filters['resolved_to']);
        }

        $summaryRow = (clone $baseQuery)
            ->selectRaw(
                'COUNT(*) as total_count, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as income_total, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as expense_total, '.
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as transfer_total',
                [
                    TransactionType::Income->value,
                    TransactionType::Expense->value,
                    TransactionType::Transfer->value,
                ]
            )
            ->first();

        $transactions = (clone $baseQuery)
            ->with(['wallet', 'targetWallet', 'category'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $wallets = $user->wallets()
            ->orderBy('type')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        $categories = Category::availableFor($user)
            ->orderBy('type')
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('transactions.index', [
            'user' => $user,
            'transactions' => $transactions,
            'wallets' => $wallets,
            'categories' => $categories,
            'transactionTypes' => TransactionType::cases(),
            'filters' => $filters,
            'summary' => [
                'count' => (int) ($summaryRow->total_count ?? 0),
                'income' => (float) ($summaryRow->income_total ?? 0),
                'expense' => (float) ($summaryRow->expense_total ?? 0),
                'transfer' => (float) ($summaryRow->transfer_total ?? 0),
            ],
        ]);
    }

    /**
     * Store a newly recorded transaction and synchronize wallet balances.
     */
    public function store(StoreTransactionRequest $request, RecordTransaction $action): RedirectResponse
    {
        Gate::authorize('create', Transaction::class);

        $validated = $request->validated();
        [$type, $wallet, $targetWallet, $category] = $this->resolveAuthorizedRelations($validated);

        $transaction = $action->handle(
            user: $request->user(),
            type: $type,
            wallet: $wallet,
            amount: $validated['amount'],
            transactionDate: $validated['transaction_date'],
            category: $category,
            targetWallet: $targetWallet,
            note: $validated['note'] ?? null,
        );

        $redirect = redirect($this->resolveRedirectTarget($validated['redirect_to'] ?? null))
            ->with('success', 'Transaksi berhasil dicatat.');

        return $this->attachBudgetWarningIfNeeded(
            $redirect,
            $request->user(),
            $type,
            $category,
            $transaction->transaction_date
        );
    }

    /**
     * Update an existing transaction and reconcile affected wallet balances.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction, UpdateTransaction $action): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $validated = $request->validated();
        [$type, $wallet, $targetWallet, $category] = $this->resolveAuthorizedRelations($validated);

        $updated = $action->handle(
            user: $request->user(),
            transaction: $transaction,
            type: $type,
            wallet: $wallet,
            amount: $validated['amount'],
            transactionDate: $validated['transaction_date'],
            category: $category,
            targetWallet: $targetWallet,
            note: $validated['note'] ?? null,
        );

        $redirect = redirect($this->resolveRedirectTarget($validated['redirect_to'] ?? null))
            ->with('success', 'Transaksi berhasil diperbarui.');

        return $this->attachBudgetWarningIfNeeded(
            $redirect,
            $request->user(),
            $type,
            $category,
            $updated->transaction_date
        );
    }

    /**
     * Remove a transaction and revert its effect on wallet balances.
     */
    public function destroy(Request $request, Transaction $transaction, DeleteTransaction $action): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $action->handle($request->user(), $transaction);

        return redirect($this->resolveRedirectTarget($request->input('redirect_to')))
            ->with('success', 'Transaksi berhasil dihapus dan saldo disesuaikan.');
    }

    /**
     * Resolve and authorize the wallet, optional target wallet, and optional category.
     *
     * @param  array<string, mixed>  $validated
     * @return array{0: TransactionType, 1: Wallet, 2: ?Wallet, 3: ?Category}
     */
    private function resolveAuthorizedRelations(array $validated): array
    {
        $type = TransactionType::from((string) $validated['type']);
        $wallet = Wallet::query()->findOrFail((int) $validated['wallet_id']);

        Gate::authorize('update', $wallet);

        $targetWallet = null;
        $category = null;

        if ($type === TransactionType::Transfer) {
            $targetWallet = Wallet::query()->findOrFail((int) $validated['target_wallet_id']);
            Gate::authorize('update', $targetWallet);
        } else {
            $category = Category::query()->findOrFail((int) $validated['category_id']);
            Gate::authorize('view', $category);
        }

        return [$type, $wallet, $targetWallet, $category];
    }

    /**
     * Extract and normalize query filters for the transactions index view.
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
    private function extractFilters(Request $request): array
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

        $dateFrom = $this->parseDateOrNull($request->query('date_from'));
        $dateTo = $this->parseDateOrNull($request->query('date_to'));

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

    private function parseDateOrNull(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value))?->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolveRedirectTarget(?string $redirectTo): string
    {
        if (
            is_string($redirectTo)
            && str_starts_with($redirectTo, '/')
            && ! str_starts_with($redirectTo, '//')
            && ! str_starts_with($redirectTo, '/\\')
            && ! Str::contains($redirectTo, ["\r", "\n", '\\'])
        ) {
            return $redirectTo;
        }

        return route('transactions.index');
    }

    private function attachBudgetWarningIfNeeded(
        RedirectResponse $redirect,
        User $user,
        TransactionType $type,
        ?Category $category,
        CarbonInterface|string $transactionDate
    ): RedirectResponse {
        if ($type !== TransactionType::Expense || ! $category) {
            return $redirect;
        }

        $warning = BudgetProgressCalculator::evaluateCategoryAlert($user, $category->id, $transactionDate);

        return $warning !== null ? $redirect->with('warning', $warning) : $redirect;
    }
}
