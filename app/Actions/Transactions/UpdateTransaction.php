<?php

namespace App\Actions\Transactions;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateTransaction
{
    /**
     * Update an existing transaction and atomically reconcile all affected wallet balances.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function handle(
        User $user,
        Transaction $transaction,
        TransactionType $type,
        Wallet $wallet,
        float|int|string $amount,
        CarbonInterface|string $transactionDate,
        ?Category $category = null,
        ?Wallet $targetWallet = null,
        ?string $note = null,
    ): Transaction {
        $newAmountCents = (int) round(((float) $amount) * 100);

        if ($newAmountCents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal transaksi harus lebih dari 0.',
            ])->errorBag('transactionUpdate');
        }

        if ($type === TransactionType::Transfer) {
            if (! $targetWallet) {
                throw ValidationException::withMessages([
                    'target_wallet_id' => 'Pilih dompet tujuan untuk transaksi transfer.',
                ])->errorBag('transactionUpdate');
            }

            if ($wallet->id === $targetWallet->id) {
                throw ValidationException::withMessages([
                    'target_wallet_id' => 'Dompet tujuan harus berbeda dari dompet asal.',
                ])->errorBag('transactionUpdate');
            }
        }

        return DB::transaction(function () use (
            $user,
            $transaction,
            $type,
            $wallet,
            $newAmountCents,
            $transactionDate,
            $category,
            $targetWallet,
            $note,
        ): Transaction {
            $lockedTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->id);

            if ($lockedTransaction->user_id !== $user->id) {
                throw new AuthorizationException('Anda tidak berhak mengubah transaksi ini.');
            }

            $walletIds = collect([
                $lockedTransaction->wallet_id,
                $lockedTransaction->target_wallet_id,
                $wallet->id,
                $type === TransactionType::Transfer ? $targetWallet?->id : null,
            ])
                ->filter()
                ->unique()
                ->sort()
                ->values();

            $lockedWallets = Wallet::query()
                ->whereIn('id', $walletIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $newSource = $lockedWallets->get($wallet->id);
            if (! $newSource || $newSource->user_id !== $user->id) {
                throw new AuthorizationException('Anda tidak berhak menggunakan dompet ini.');
            }

            $newTarget = null;
            if ($type === TransactionType::Transfer) {
                $newTarget = $lockedWallets->get($targetWallet->id);
                if (! $newTarget || $newTarget->user_id !== $user->id) {
                    throw new AuthorizationException('Anda tidak berhak menggunakan dompet tujuan ini.');
                }
            }

            $balancesCents = $lockedWallets->mapWithKeys(
                fn (Wallet $item, int $id): array => [$id => (int) round(((float) $item->balance) * 100)]
            )->all();
            $initialBalancesCents = $balancesCents;

            // Step 1: Revert the old transaction's effect on involved wallets.
            $oldAmountCents = (int) round(((float) $lockedTransaction->amount) * 100);
            $oldWalletId = $lockedTransaction->wallet_id;
            $oldTargetWalletId = $lockedTransaction->target_wallet_id;

            match ($lockedTransaction->type) {
                TransactionType::Income => $balancesCents[$oldWalletId] -= $oldAmountCents,
                TransactionType::Expense => $balancesCents[$oldWalletId] += $oldAmountCents,
                TransactionType::Transfer => (function () use (&$balancesCents, $oldWalletId, $oldTargetWalletId, $oldAmountCents): void {
                    $balancesCents[$oldWalletId] += $oldAmountCents;
                    if ($oldTargetWalletId !== null && array_key_exists($oldTargetWalletId, $balancesCents)) {
                        $balancesCents[$oldTargetWalletId] -= $oldAmountCents;
                    }
                })(),
            };

            // Step 2: Apply the new transaction's effect.
            if ($type === TransactionType::Transfer) {
                if ($newAmountCents > $balancesCents[$newSource->id]) {
                    throw ValidationException::withMessages([
                        'amount' => 'Saldo dompet asal tidak mencukupi untuk melakukan transfer ini.',
                    ])->errorBag('transactionUpdate');
                }

                $balancesCents[$newSource->id] -= $newAmountCents;
                $balancesCents[$newTarget->id] += $newAmountCents;
            } elseif ($type === TransactionType::Income) {
                $balancesCents[$newSource->id] += $newAmountCents;
            } else {
                $balancesCents[$newSource->id] -= $newAmountCents;
            }

            foreach ($balancesCents as $id => $cents) {
                if ($cents !== $initialBalancesCents[$id]) {
                    $lockedWallet = $lockedWallets->get($id);
                    $lockedWallet->balance = number_format($cents / 100, 2, '.', '');
                    $lockedWallet->save();
                }
            }

            $resolvedDate = $transactionDate instanceof CarbonInterface
                ? $transactionDate->toDateString()
                : Carbon::parse($transactionDate)->toDateString();

            $cleanNote = is_string($note) ? trim($note) : null;

            $lockedTransaction->update([
                'wallet_id' => $newSource->id,
                'target_wallet_id' => $type === TransactionType::Transfer ? $newTarget?->id : null,
                'category_id' => $type === TransactionType::Transfer ? null : $category?->id,
                'type' => $type,
                'amount' => number_format($newAmountCents / 100, 2, '.', ''),
                'transaction_date' => $resolvedDate,
                'note' => $cleanNote !== '' ? $cleanNote : null,
            ]);

            return $lockedTransaction->fresh();
        });
    }
}
