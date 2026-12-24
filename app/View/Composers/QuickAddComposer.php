<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Support\RapCashCatalog;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuickAddComposer
{
    /**
     * Supply wallets, categories, and currency metadata for the global Quick Add modal.
     */
    public function compose(View $view): void
    {
        $user = Auth::user();

        if (! $user) {
            $view->with([
                'quickAddWallets' => collect(),
                'quickAddCategories' => collect(),
                'quickAddCurrency' => 'IDR',
            ]);

            return;
        }

        $currency = $user->currency ?? 'IDR';

        $wallets = $user->wallets()
            ->orderBy('type')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn ($wallet): array => [
                'id' => $wallet->id,
                'name' => $wallet->name,
                'type' => $wallet->type->value,
                'typeLabel' => $wallet->type->label(),
                'balance' => (float) $wallet->balance,
                'formattedBalance' => RapCashCatalog::formatMoney($wallet->balance, $currency),
                'icon' => $wallet->icon ?: 'wallet',
                'color' => RapCashCatalog::safeHexColor($wallet->color),
            ])
            ->values();

        $categories = Category::availableFor($user)
            ->orderBy('type')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'type' => $category->type->value,
                'icon' => $category->icon ?: 'tag',
                'color' => RapCashCatalog::safeHexColor($category->color),
            ])
            ->values();

        $view->with([
            'quickAddWallets' => $wallets,
            'quickAddCategories' => $categories,
            'quickAddCurrency' => $currency,
        ]);
    }
}
