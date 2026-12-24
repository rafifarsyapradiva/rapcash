<?php

namespace App\Http\Controllers;

use App\Actions\Transactions\DeleteTransaction;
use App\Actions\Transactions\ExportTransactionsCsv;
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
use App\Support\TransactionFilter;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    /**
     * Display the paginated transaction ledger with search, filters, and summary totals.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        Gate::authorize('viewAny', Transaction::class);

        $filters = TransactionFilter::fromRequest($request);

        $baseQuery = Transaction::query()
            ->where('user_id', $user->id)
            ->filter($filters);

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
            ->orderedForLedger()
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
            'exportQuery' => TransactionFilter::toQueryParameters($filters),
            'summary' => [
                'count' => (int) ($summaryRow->total_count ?? 0),
                'income' => (float) ($summaryRow->income_total ?? 0),
                'expense' => (float) ($summaryRow->expense_total ?? 0),
                'transfer' => (float) ($summaryRow->transfer_total ?? 0),
            ],
        ]);
    }

    /**
     * Stream filtered transactions for the authenticated user as a CSV download.
     */
    public function export(Request $request, ExportTransactionsCsv $exporter): StreamedResponse
    {
        Gate::authorize('viewAny', Transaction::class);

        $filters = TransactionFilter::fromRequest($request);

        return $exporter->handle($request->user(), $filters);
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
