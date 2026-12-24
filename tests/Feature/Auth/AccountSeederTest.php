<?php

namespace Tests\Feature\Auth;

use App\Enums\WalletType;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\AccountSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_seeder_registers_default_accounts_with_provisioned_defaults(): void
    {
        $this->seed(AccountSeeder::class);

        $user = User::query()->where('email', AccountSeeder::DEFAULT_EMAIL)->first();

        $this->assertNotNull($user);
        $this->assertSame(AccountSeeder::DEFAULT_NAME, $user->name);
        $this->assertSame('IDR', $user->currency);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check(AccountSeeder::DEFAULT_PASSWORD, $user->password));

        $wallet = Wallet::query()->where('user_id', $user->id)->where('name', 'Tunai')->first();
        $this->assertNotNull($wallet);
        $this->assertSame(WalletType::Cash, $wallet->type);

        $this->assertSame(13, Category::availableFor($user)->count());
    }

    public function test_account_seeder_is_idempotent_when_run_repeatedly(): void
    {
        $this->seed(AccountSeeder::class);
        $this->seed(AccountSeeder::class);

        $this->assertSame(1, User::query()->where('email', AccountSeeder::DEFAULT_EMAIL)->count());
        $this->assertSame(1, User::query()->where('email', 'test@example.com')->count());

        $user = User::query()->where('email', AccountSeeder::DEFAULT_EMAIL)->firstOrFail();
        $this->assertSame(1, Wallet::query()->where('user_id', $user->id)->count());
        $this->assertSame(13, Category::query()->whereNull('user_id')->where('is_default', true)->count());
    }

    public function test_seeded_account_can_login_and_logout_repeatedly(): void
    {
        $this->seed(DatabaseSeeder::class);

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $loginResponse = $this->post('/login', [
                'email' => AccountSeeder::DEFAULT_EMAIL,
                'password' => AccountSeeder::DEFAULT_PASSWORD,
            ]);

            $this->assertAuthenticated();
            $loginResponse->assertRedirect(route('dashboard', absolute: false));

            $dashboardResponse = $this->get(route('dashboard'));
            $dashboardResponse->assertOk();

            $logoutResponse = $this->post('/logout');
            $this->assertGuest();
            $logoutResponse->assertRedirect('/');
        }
    }
}
