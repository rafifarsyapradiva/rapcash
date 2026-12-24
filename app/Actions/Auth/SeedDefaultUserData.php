<?php

namespace App\Actions\Auth;

use App\Enums\WalletType;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\DefaultCategorySeeder;
use Illuminate\Support\Facades\DB;

class SeedDefaultUserData
{
    /**
     * Provision default wallet and ensure default system categories exist for a new user.
     */
    public function handle(User $user): void
    {
        DB::transaction(function () use ($user): void {
            if (! Category::query()->whereNull('user_id')->where('is_default', true)->exists()) {
                (new DefaultCategorySeeder)->run();
            }

            Wallet::query()->firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => 'Tunai',
                ],
                [
                    'type' => WalletType::Cash,
                    'balance' => 0,
                    'icon' => 'wallet',
                    'color' => '#10B981',
                ]
            );
        });
    }
}
