<?php

namespace Database\Seeders;

use App\Actions\Auth\SeedDefaultUserData;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccountSeeder extends Seeder
{
    public const DEFAULT_NAME = 'Akun Demo RapCash';

    public const DEFAULT_EMAIL = 'demo@rapcash.com';

    public const DEFAULT_PASSWORD = 'password';

    /**
     * Seed pre-registered accounts and provision their default wallet and categories.
     */
    public function run(): void
    {
        $seedDefaultUserData = app(SeedDefaultUserData::class);

        $accounts = [
            [
                'name' => self::DEFAULT_NAME,
                'email' => self::DEFAULT_EMAIL,
                'password' => self::DEFAULT_PASSWORD,
                'currency' => 'IDR',
            ],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => self::DEFAULT_PASSWORD,
                'currency' => 'IDR',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->updateOrCreate(
                ['email' => Str::lower($account['email'])],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'currency' => $account['currency'],
                    'email_verified_at' => now(),
                ]
            );

            $seedDefaultUserData->handle($user);
        }
    }
}
