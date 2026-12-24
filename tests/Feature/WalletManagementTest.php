<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Enums\WalletType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_wallet_routes(): void
    {
        $wallet = Wallet::factory()->create();

        $this->get(route('wallets.index'))->assertRedirect(route('login'));
        $this->post(route('wallets.store'), [])->assertRedirect(route('login'));
        $this->patch(route('wallets.update', $wallet), [])->assertRedirect(route('login'));
        $this->delete(route('wallets.destroy', $wallet))->assertRedirect(route('login'));
        $this->post(route('wallets.transfer'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_only_their_wallets_and_combined_balance(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $otherUser = User::factory()->create();

        Wallet::factory()->for($user)->create([
            'name' => 'Dompet Utama',
            'type' => WalletType::Cash,
            'balance' => 250000,
            'icon' => 'wallet',
            'color' => '#10B981',
        ]);

        Wallet::factory()->for($user)->create([
            'name' => 'BCA Tabungan',
            'type' => WalletType::Bank,
            'balance' => 1250000,
            'icon' => 'landmark',
            'color' => '#0EA5E9',
        ]);

        Wallet::factory()->for($otherUser)->create([
            'name' => 'Dompet Rahasia Orang Lain',
            'balance' => 9999999,
        ]);

        $response = $this->actingAs($user)->get(route('wallets.index'));

        $response->assertOk();
        $response->assertSee('Dompet Utama');
        $response->assertSee('BCA Tabungan');
        $response->assertSee('Rp 1.500.000');
        $response->assertDontSee('Dompet Rahasia Orang Lain');
    }

    public function test_user_can_create_a_wallet_with_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('wallets.store'), [
            'name' => 'GoPay Harian',
            'type' => WalletType::Ewallet->value,
            'balance' => 350000.50,
            'icon' => 'smartphone',
            'color' => '#0EA5E9',
        ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('wallets', [
            'user_id' => $user->id,
            'name' => 'GoPay Harian',
            'type' => WalletType::Ewallet->value,
            'balance' => 350000.50,
            'icon' => 'smartphone',
            'color' => '#0EA5E9',
        ]);
    }

    public function test_wallet_creation_validates_required_and_allowed_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('wallets.index'))
            ->post(route('wallets.store'), [
                'name' => '',
                'type' => 'crypto',
                'balance' => -5000,
                'icon' => 'invalid-icon',
                'color' => 'not-a-hex',
            ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHasErrorsIn('walletStore', ['name', 'type', 'balance', 'icon', 'color']);
        $this->assertSame(0, Wallet::query()->where('user_id', $user->id)->count());
    }

    public function test_user_can_update_their_own_wallet(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create([
            'name' => 'Tunai Lama',
            'type' => WalletType::Cash,
            'balance' => 100000,
            'icon' => 'wallet',
            'color' => '#10B981',
        ]);

        $response = $this->actingAs($user)->patch(route('wallets.update', $wallet), [
            'name' => 'Kas Kecil',
            'type' => WalletType::Other->value,
            'balance' => 175000,
            'icon' => 'coins',
            'color' => '#F59E0B',
        ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHas('success');

        $wallet->refresh();
        $this->assertSame('Kas Kecil', $wallet->name);
        $this->assertSame(WalletType::Other, $wallet->type);
        $this->assertSame('175000.00', $wallet->balance);
        $this->assertSame('coins', $wallet->icon);
        $this->assertSame('#F59E0B', $wallet->color);
    }

    public function test_user_cannot_update_another_users_wallet(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherWallet = Wallet::factory()->for($otherUser)->create(['name' => 'BCA Milik Lain']);

        $response = $this->actingAs($user)->patch(route('wallets.update', $otherWallet), [
            'name' => 'Dibajak',
            'type' => WalletType::Bank->value,
            'balance' => 0,
            'icon' => 'landmark',
            'color' => '#10B981',
        ]);

        $response->assertForbidden();
        $this->assertSame('BCA Milik Lain', $otherWallet->fresh()->name);
    }

    public function test_user_can_delete_their_own_wallet_but_not_another_users_wallet(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownWallet = Wallet::factory()->for($user)->create();
        $otherWallet = Wallet::factory()->for($otherUser)->create();

        $this->actingAs($user)
            ->delete(route('wallets.destroy', $otherWallet))
            ->assertForbidden();

        $this->assertDatabaseHas('wallets', ['id' => $otherWallet->id]);

        $response = $this->actingAs($user)->delete(route('wallets.destroy', $ownWallet));
        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('wallets', ['id' => $ownWallet->id]);
    }

    public function test_user_can_transfer_balance_atomically_between_their_own_wallets(): void
    {
        $user = User::factory()->create();
        $source = Wallet::factory()->for($user)->create([
            'name' => 'BCA',
            'type' => WalletType::Bank,
            'balance' => 1000000,
        ]);
        $target = Wallet::factory()->for($user)->create([
            'name' => 'GoPay',
            'type' => WalletType::Ewallet,
            'balance' => 150000,
        ]);

        $response = $this->actingAs($user)->post(route('wallets.transfer'), [
            'source_wallet_id' => $source->id,
            'target_wallet_id' => $target->id,
            'amount' => 250000,
            'transaction_date' => '2026-12-24',
            'note' => 'Top up saldo GoPay',
        ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHas('success');

        $this->assertSame('750000.00', $source->fresh()->balance);
        $this->assertSame('400000.00', $target->fresh()->balance);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $source->id,
            'target_wallet_id' => $target->id,
            'category_id' => null,
            'type' => TransactionType::Transfer->value,
            'amount' => 250000.00,
            'note' => 'Top up saldo GoPay',
        ]);

        $transaction = Transaction::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('2026-12-24', $transaction->transaction_date->toDateString());
        $this->assertSame(1, Transaction::query()->where('user_id', $user->id)->count());
    }

    public function test_transfer_rejects_same_wallet_and_insufficient_balance_without_mutating_balances(): void
    {
        $user = User::factory()->create();
        $source = Wallet::factory()->for($user)->create(['balance' => 100000]);
        $target = Wallet::factory()->for($user)->create(['balance' => 50000]);

        $sameWalletResponse = $this->actingAs($user)
            ->from(route('wallets.index'))
            ->post(route('wallets.transfer'), [
                'source_wallet_id' => $source->id,
                'target_wallet_id' => $source->id,
                'amount' => 10000,
            ]);

        $sameWalletResponse->assertRedirect(route('wallets.index'));
        $sameWalletResponse->assertSessionHasErrorsIn('walletTransfer', ['target_wallet_id']);

        $insufficientResponse = $this->actingAs($user)
            ->from(route('wallets.index'))
            ->post(route('wallets.transfer'), [
                'source_wallet_id' => $source->id,
                'target_wallet_id' => $target->id,
                'amount' => 150000,
            ]);

        $insufficientResponse->assertRedirect(route('wallets.index'));
        $insufficientResponse->assertSessionHasErrorsIn('walletTransfer', ['amount']);

        $this->assertSame('100000.00', $source->fresh()->balance);
        $this->assertSame('50000.00', $target->fresh()->balance);
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_user_cannot_transfer_using_another_users_wallet(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownWallet = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $otherWallet = Wallet::factory()->for($otherUser)->create(['balance' => 500000]);

        $this->actingAs($user)->post(route('wallets.transfer'), [
            'source_wallet_id' => $otherWallet->id,
            'target_wallet_id' => $ownWallet->id,
            'amount' => 100000,
        ])->assertForbidden();

        $this->actingAs($user)->post(route('wallets.transfer'), [
            'source_wallet_id' => $ownWallet->id,
            'target_wallet_id' => $otherWallet->id,
            'amount' => 100000,
        ])->assertForbidden();

        $this->assertSame('500000.00', $ownWallet->fresh()->balance);
        $this->assertSame('500000.00', $otherWallet->fresh()->balance);
        $this->assertSame(0, Transaction::query()->count());
    }
}
