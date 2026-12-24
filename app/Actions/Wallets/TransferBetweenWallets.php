<?php

namespace App\Actions\Wallets;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferBetweenWallets
{
    /**
     * Atomically transfer funds between two wallets owned by the same user.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function handle(
        User $user,
        Wallet $sourceWallet,
        Wallet $targetWallet,
        float|int|string $amount,
        CarbonInterface|string|null $transactionDate = null,
        ?string $note = null,
        string $errorBag = 'walletTransfer',
    ): Transaction {
        $amountCents = (int) round(((float) $amount) * 100);

        if ($amountCents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal transfer harus lebih dari 0.',
            ])->errorBag($errorBag);
        }

        if ($sourceWallet->id === $targetWallet->id) {
            throw ValidationException::withMessages([
                'target_wallet_id' => 'Dompet tujuan harus berbeda dari dompet asal.',
            ])->errorBag($errorBag);
        }

        return DB::transaction(function () use ($user, $sourceWallet, $targetWallet, $amountCents, $transactionDate, $note, $errorBag): Transaction {
            $lockedWallets = Wallet::query()
                ->whereIn('id', [$sourceWallet->id, $targetWallet->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lockedSource = $lockedWallets->get($sourceWallet->id);
            $lockedTarget = $lockedWallets->get($targetWallet->id);

            if (! $lockedSource || ! $lockedTarget) {
                throw ValidationException::withMessages([
                    'source_wallet_id' => 'Dompet asal atau tujuan tidak ditemukan.',
                ])->errorBag($errorBag);
            }

            if ($lockedSource->user_id !== $user->id || $lockedTarget->user_id !== $user->id) {
                throw new AuthorizationException('Anda tidak berhak memindahkan saldo dari atau ke dompet ini.');
            }

            $sourceCents = (int) round(((float) $lockedSource->balance) * 100);
            $targetCents = (int) round(((float) $lockedTarget->balance) * 100);

            if ($amountCents > $sourceCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Saldo dompet asal tidak mencukupi untuk melakukan transfer ini.',
                ])->errorBag($errorBag);
            }

            $lockedSource->balance = number_format(($sourceCents - $amountCents) / 100, 2, '.', '');
            $lockedTarget->balance = number_format(($targetCents + $amountCents) / 100, 2, '.', '');

            $lockedSource->save();
            $lockedTarget->save();

            $resolvedDate = $transactionDate instanceof CarbonInterface
                ? $transactionDate->toDateString()
                : ($transactionDate ? Carbon::parse($transactionDate)->toDateString() : now()->toDateString());

            $cleanNote = is_string($note) ? trim($note) : null;

            return Transaction::query()->create([
                'user_id' => $user->id,
                'wallet_id' => $lockedSource->id,
                'target_wallet_id' => $lockedTarget->id,
                'category_id' => null,
                'type' => TransactionType::Transfer,
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'transaction_date' => $resolvedDate,
                'note' => $cleanNote !== '' ? $cleanNote : null,
            ]);
        });
    }
}
