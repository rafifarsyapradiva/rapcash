<?php

namespace App\Actions\Transactions;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class DeleteTransaction
{
    /**
     * Delete a transaction and atomically revert its balance effect on involved wallets.
     *
     * @throws AuthorizationException
     */
    public function handle(User $user, Transaction $transaction): void
    {
        DB::transaction(function () use ($user, $transaction): void {
            $lockedTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->id);

            if ($lockedTransaction->user_id !== $user->id) {
                throw new AuthorizationException('Anda tidak berhak menghapus transaksi ini.');
            }

            $walletIds = collect([
                $lockedTransaction->wallet_id,
                $lockedTransaction->target_wallet_id,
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

            $amountCents = (int) round(((float) $lockedTransaction->amount) * 100);
            $source = $lockedWallets->get($lockedTransaction->wallet_id);
            $target = $lockedTransaction->target_wallet_id !== null
                ? $lockedWallets->get($lockedTransaction->target_wallet_id)
                : null;

            if ($source) {
                $sourceCents = (int) round(((float) $source->balance) * 100);

                $updatedSourceCents = match ($lockedTransaction->type) {
                    TransactionType::Income => $sourceCents - $amountCents,
                    TransactionType::Expense, TransactionType::Transfer => $sourceCents + $amountCents,
                };

                $source->balance = number_format($updatedSourceCents / 100, 2, '.', '');
                $source->save();
            }

            if ($lockedTransaction->type === TransactionType::Transfer && $target) {
                $targetCents = (int) round(((float) $target->balance) * 100);
                $target->balance = number_format(($targetCents - $amountCents) / 100, 2, '.', '');
                $target->save();
            }

            $lockedTransaction->delete();
        });
    }
}
