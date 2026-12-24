<?php

namespace App\Actions\Transactions;

use App\Actions\Wallets\TransferBetweenWallets;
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

class RecordTransaction
{
    public function __construct(
        private TransferBetweenWallets $transferAction,
    ) {}

    /**
     * Record a new transaction and synchronize affected wallet balances atomically.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function handle(
        User $user,
        TransactionType $type,
        Wallet $wallet,
        float|int|string $amount,
        CarbonInterface|string $transactionDate,
        ?Category $category = null,
        ?Wallet $targetWallet = null,
        ?string $note = null,
    ): Transaction {
        if ($type === TransactionType::Transfer) {
            if (! $targetWallet) {
                throw ValidationException::withMessages([
                    'target_wallet_id' => 'Pilih dompet tujuan untuk transaksi transfer.',
                ])->errorBag('transactionStore');
            }

            return $this->transferAction->handle(
                user: $user,
                sourceWallet: $wallet,
                targetWallet: $targetWallet,
                amount: $amount,
                transactionDate: $transactionDate,
                note: $note,
                errorBag: 'transactionStore',
            );
        }

        $amountCents = (int) round(((float) $amount) * 100);

        if ($amountCents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal transaksi harus lebih dari 0.',
            ])->errorBag('transactionStore');
        }

        return DB::transaction(function () use ($user, $type, $wallet, $category, $amountCents, $transactionDate, $note): Transaction {
            $lockedWallet = Wallet::query()
                ->lockForUpdate()
                ->findOrFail($wallet->id);

            if ($lockedWallet->user_id !== $user->id) {
                throw new AuthorizationException('Anda tidak berhak menggunakan dompet ini.');
            }

            $currentCents = (int) round(((float) $lockedWallet->balance) * 100);
            $newCents = $type === TransactionType::Income
                ? $currentCents + $amountCents
                : $currentCents - $amountCents;

            $lockedWallet->balance = number_format($newCents / 100, 2, '.', '');
            $lockedWallet->save();

            $resolvedDate = $transactionDate instanceof CarbonInterface
                ? $transactionDate->toDateString()
                : Carbon::parse($transactionDate)->toDateString();

            $cleanNote = is_string($note) ? trim($note) : null;

            return Transaction::query()->create([
                'user_id' => $user->id,
                'wallet_id' => $lockedWallet->id,
                'target_wallet_id' => null,
                'category_id' => $category?->id,
                'type' => $type,
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'transaction_date' => $resolvedDate,
                'note' => $cleanNote !== '' ? $cleanNote : null,
            ]);
        });
    }
}
