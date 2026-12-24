<?php

namespace Tests\Feature\Auth;

use App\Actions\Auth\SeedDefaultUserData;
use App\Enums\WalletType;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registering_user_automatically_provisions_default_wallet_and_categories(): void
    {
        $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::query()->where('email', 'siti@example.com')->firstOrFail();

        $this->assertSame('IDR', $user->currency);
        $this->assertSame(1, Wallet::query()->where('user_id', $user->id)->count());

        $wallet = Wallet::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Tunai', $wallet->name);
        $this->assertSame(WalletType::Cash, $wallet->type);
        $this->assertSame('0.00', $wallet->balance);

        $availableCategories = Category::availableFor($user)->get();
        $this->assertCount(13, $availableCategories);
    }

    public function test_default_user_provisioning_action_is_idempotent(): void
    {
        $user = User::factory()->create();

        $action = app(SeedDefaultUserData::class);
        $action->handle($user);
        $action->handle($user);

        $this->assertSame(1, Wallet::query()->where('user_id', $user->id)->count());
        $this->assertSame(13, Category::query()->whereNull('user_id')->where('is_default', true)->count());
    }
}
