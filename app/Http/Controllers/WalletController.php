<?php

namespace App\Http\Controllers;

use App\Actions\Wallets\TransferBetweenWallets;
use App\Enums\TransactionType;
use App\Enums\WalletType;
use App\Http\Requests\Wallets\StoreWalletRequest;
use App\Http\Requests\Wallets\TransferWalletRequest;
use App\Http\Requests\Wallets\UpdateWalletRequest;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Support\RapCashCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WalletController extends Controller
{
    /**
     * Display the authenticated user's wallets and recent transfers.
     */
    public function index(): View
    {
        $user = request()->user();

        Gate::authorize('viewAny', Wallet::class);

        $wallets = $user->wallets()
            ->withCount(['transactions', 'incomingTransfers'])
            ->orderBy('type')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        $totalBalance = $wallets->sum(fn (Wallet $wallet): float => (float) $wallet->balance);

        $recentTransfers = Transaction::query()
            ->where('user_id', $user->id)
            ->where('type', TransactionType::Transfer)
            ->with(['wallet', 'targetWallet'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('wallets.index', [
            'user' => $user,
            'wallets' => $wallets,
            'totalBalance' => $totalBalance,
            'recentTransfers' => $recentTransfers,
            'walletTypes' => WalletType::cases(),
            'walletIcons' => RapCashCatalog::WALLET_ICONS,
            'colorPalette' => RapCashCatalog::COLOR_PALETTE,
        ]);
    }

    /**
     * Store a newly created wallet.
     */
    public function store(StoreWalletRequest $request): RedirectResponse
    {
        Gate::authorize('create', Wallet::class);

        $request->user()->wallets()->create($request->validated());

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Dompet baru berhasil ditambahkan.');
    }

    /**
     * Update the specified wallet.
     */
    public function update(UpdateWalletRequest $request, Wallet $wallet): RedirectResponse
    {
        Gate::authorize('update', $wallet);

        $wallet->update($request->validated());

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Informasi dompet berhasil diperbarui.');
    }

    /**
     * Remove the specified wallet.
     */
    public function destroy(Wallet $wallet): RedirectResponse
    {
        Gate::authorize('delete', $wallet);

        $wallet->delete();

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Dompet berhasil dihapus.');
    }

    /**
     * Transfer funds atomically between two wallets belonging to the user.
     */
    public function transfer(TransferWalletRequest $request, TransferBetweenWallets $action): RedirectResponse
    {
        $validated = $request->validated();

        $sourceWallet = Wallet::query()->findOrFail($validated['source_wallet_id']);
        $targetWallet = Wallet::query()->findOrFail($validated['target_wallet_id']);

        Gate::authorize('update', $sourceWallet);
        Gate::authorize('update', $targetWallet);

        $action->handle(
            user: $request->user(),
            sourceWallet: $sourceWallet,
            targetWallet: $targetWallet,
            amount: $validated['amount'],
            transactionDate: $validated['transaction_date'] ?? null,
            note: $validated['note'] ?? null,
        );

        return redirect()
            ->route('wallets.index')
            ->with('success', "Transfer ke {$targetWallet->name} berhasil dicatat.");
    }
}
