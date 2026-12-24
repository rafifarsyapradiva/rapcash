<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\TransactionType;
use App\Enums\WalletType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\DefaultCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_transaction_routes(): void
    {
        $transaction = Transaction::factory()->create();

        $this->get('/transactions')->assertRedirect(route('login'));
        $this->post('/transactions', [])->assertRedirect(route('login'));
        $this->patch("/transactions/{$transaction->id}", [])->assertRedirect(route('login'));
        $this->delete("/transactions/{$transaction->id}")->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_only_their_own_transactions(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $otherUser = User::factory()->create();

        $wallet = Wallet::factory()->for($user)->create(['name' => 'BCA Utama']);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Kopi']);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 35000,
            'transaction_date' => '2026-12-24',
            'note' => 'Kopi Susu Pagi',
        ]);

        $otherWallet = Wallet::factory()->for($otherUser)->create();
        $otherCategory = Category::factory()->for($otherUser)->expense()->create();

        Transaction::factory()->for($otherUser)->expense()->create([
            'wallet_id' => $otherWallet->id,
            'category_id' => $otherCategory->id,
            'amount' => 999000,
            'transaction_date' => '2026-12-24',
            'note' => 'Transaksi Rahasia Orang Lain',
        ]);

        $response = $this->actingAs($user)->get(route('transactions.index'));

        $response->assertOk();
        $response->assertSee('Kopi Susu Pagi');
        $response->assertSee('Rp 35.000');
        $response->assertDontSee('Transaksi Rahasia Orang Lain');
    }

    public function test_recording_income_increases_wallet_balance_atomically(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['balance' => 150000.25]);
        $category = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Income->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 2500000.50,
            'transaction_date' => '2026-12-24',
            'note' => 'Gaji Bulanan',
        ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('success');

        $this->assertSame('2650000.75', $wallet->fresh()->balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'target_wallet_id' => null,
            'category_id' => $category->id,
            'type' => TransactionType::Income->value,
            'amount' => 2500000.50,
            'note' => 'Gaji Bulanan',
        ]);
    }

    public function test_recording_expense_decreases_wallet_balance_including_from_zero(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['balance' => 0]);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum']);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 45000,
            'transaction_date' => '2026-12-24',
            'note' => 'Makan Siang',
        ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('success');

        $this->assertSame('-45000.00', $wallet->fresh()->balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => TransactionType::Expense->value,
            'amount' => 45000.00,
            'note' => 'Makan Siang',
        ]);
    }

    public function test_recording_transfer_via_transactions_store_updates_both_wallets_atomically(): void
    {
        $user = User::factory()->create();
        $source = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $target = Wallet::factory()->for($user)->create(['balance' => 100000]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $source->id,
            'target_wallet_id' => $target->id,
            'amount' => 150000,
            'transaction_date' => '2026-12-24',
            'note' => 'Top up GoPay',
        ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('success');

        $this->assertSame('350000.00', $source->fresh()->balance);
        $this->assertSame('250000.00', $target->fresh()->balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $source->id,
            'target_wallet_id' => $target->id,
            'category_id' => null,
            'type' => TransactionType::Transfer->value,
            'amount' => 150000.00,
        ]);
    }

    public function test_transfer_via_transactions_store_rejects_insufficient_balance_in_transaction_store_bag(): void
    {
        $user = User::factory()->create();
        $source = Wallet::factory()->for($user)->create(['balance' => 50000]);
        $target = Wallet::factory()->for($user)->create(['balance' => 25000]);

        $response = $this->actingAs($user)
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'type' => TransactionType::Transfer->value,
                'wallet_id' => $source->id,
                'target_wallet_id' => $target->id,
                'amount' => 100000,
                'transaction_date' => '2026-12-24',
            ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHasErrorsIn('transactionStore', ['amount']);
        $this->assertSame('50000.00', $source->fresh()->balance);
        $this->assertSame('25000.00', $target->fresh()->balance);
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_transaction_validation_rejects_invalid_amount_mismatched_category_type_and_missing_target(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['balance' => 200000]);
        $incomeCategory = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);

        $badExpenseResponse = $this->actingAs($user)
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'type' => TransactionType::Expense->value,
                'wallet_id' => $wallet->id,
                'category_id' => $incomeCategory->id,
                'amount' => 0,
                'transaction_date' => '2026-12-24',
            ]);

        $badExpenseResponse->assertRedirect(route('transactions.index'));
        $badExpenseResponse->assertSessionHasErrorsIn('transactionStore', ['amount']);

        $mismatchCategoryResponse = $this->actingAs($user)
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'type' => TransactionType::Expense->value,
                'wallet_id' => $wallet->id,
                'category_id' => $incomeCategory->id,
                'amount' => 50000,
                'transaction_date' => '2026-12-24',
            ]);

        $mismatchCategoryResponse->assertRedirect(route('transactions.index'));
        $mismatchCategoryResponse->assertSessionHasErrorsIn('transactionStore', ['category_id']);

        $missingTargetResponse = $this->actingAs($user)
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'type' => TransactionType::Transfer->value,
                'wallet_id' => $wallet->id,
                'amount' => 50000,
                'transaction_date' => '2026-12-24',
            ]);

        $missingTargetResponse->assertRedirect(route('transactions.index'));
        $missingTargetResponse->assertSessionHasErrorsIn('transactionStore', ['target_wallet_id']);
        $this->assertSame('200000.00', $wallet->fresh()->balance);
    }

    public function test_user_cannot_create_update_or_delete_transactions_with_another_users_resources(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownWallet = Wallet::factory()->for($user)->create(['balance' => 300000]);
        $otherWallet = Wallet::factory()->for($otherUser)->create(['balance' => 500000]);
        $ownCategory = Category::factory()->for($user)->expense()->create();
        $otherCategory = Category::factory()->for($otherUser)->expense()->create();

        $otherTransaction = Transaction::factory()->for($otherUser)->expense()->create([
            'wallet_id' => $otherWallet->id,
            'category_id' => $otherCategory->id,
            'amount' => 25000,
        ]);

        // Store using another user's wallet
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $otherWallet->id,
            'category_id' => $ownCategory->id,
            'amount' => 10000,
            'transaction_date' => '2026-12-24',
        ])->assertForbidden();

        // Store using another user's custom category
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $ownWallet->id,
            'category_id' => $otherCategory->id,
            'amount' => 10000,
            'transaction_date' => '2026-12-24',
        ])->assertForbidden();

        // Update another user's transaction
        $this->actingAs($user)->patch(route('transactions.update', $otherTransaction), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $ownWallet->id,
            'category_id' => $ownCategory->id,
            'amount' => 10000,
            'transaction_date' => '2026-12-24',
        ])->assertForbidden();

        // Delete another user's transaction
        $this->actingAs($user)->delete(route('transactions.destroy', $otherTransaction))
            ->assertForbidden();

        $this->assertSame('300000.00', $ownWallet->fresh()->balance);
        $this->assertSame('500000.00', $otherWallet->fresh()->balance);
        $this->assertDatabaseHas('transactions', ['id' => $otherTransaction->id]);
    }

    public function test_updating_transaction_synchronizes_wallet_balances_across_amount_wallet_and_type_changes(): void
    {
        $user = User::factory()->create();
        $walletA = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'balance' => 500000]);
        $walletB = Wallet::factory()->for($user)->create(['name' => 'BCA', 'balance' => 1000000]);

        $expenseCat = Category::factory()->for($user)->expense()->create(['name' => 'Belanja']);
        $incomeCat = Category::factory()->for($user)->income()->create(['name' => 'Bonus']);

        // Record initial expense of 100,000 on walletA -> walletA = 400,000
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCat->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-20',
            'note' => 'Awal',
        ]);

        $transaction = Transaction::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('400000.00', $walletA->fresh()->balance);

        // 1) Update amount on same wallet (100k -> 150k) -> walletA = 350,000
        $this->actingAs($user)->patch(route('transactions.update', $transaction), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCat->id,
            'amount' => 150000,
            'transaction_date' => '2026-12-21',
            'note' => 'Nominal naik',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('350000.00', $walletA->fresh()->balance);

        // 2) Move expense from walletA to walletB and switch to income of 200k
        // walletA reverts +150k -> 500,000; walletB receives +200k -> 1,200,000
        $this->actingAs($user)->patch(route('transactions.update', $transaction), [
            'type' => TransactionType::Income->value,
            'wallet_id' => $walletB->id,
            'category_id' => $incomeCat->id,
            'amount' => 200000,
            'transaction_date' => '2026-12-22',
            'note' => 'Jadi pemasukan BCA',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('500000.00', $walletA->fresh()->balance);
        $this->assertSame('1200000.00', $walletB->fresh()->balance);

        // 3) Switch income on walletB (200k) to transfer from walletB -> walletA (300k)
        // walletB reverts -200k (1,000,000) then -300k -> 700,000; walletA +300k -> 800,000
        $this->actingAs($user)->patch(route('transactions.update', $transaction), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $walletB->id,
            'target_wallet_id' => $walletA->id,
            'amount' => 300000,
            'transaction_date' => '2026-12-23',
            'note' => 'Pindah ke Tunai',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('800000.00', $walletA->fresh()->balance);
        $this->assertSame('700000.00', $walletB->fresh()->balance);

        $transaction->refresh();
        $this->assertSame(TransactionType::Transfer, $transaction->type);
        $this->assertNull($transaction->category_id);
        $this->assertSame($walletA->id, $transaction->target_wallet_id);
    }

    public function test_deleting_transactions_reverts_wallet_balances_accurately(): void
    {
        $user = User::factory()->create();
        $walletA = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $walletB = Wallet::factory()->for($user)->create(['balance' => 200000]);
        $incomeCat = Category::factory()->for($user)->income()->create();
        $expenseCat = Category::factory()->for($user)->expense()->create();

        // +100k income on A -> A=600k
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Income->value,
            'wallet_id' => $walletA->id,
            'category_id' => $incomeCat->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-24',
        ]);
        $incomeTx = Transaction::query()->latest('id')->firstOrFail();

        // -40k expense on A -> A=560k
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCat->id,
            'amount' => 40000,
            'transaction_date' => '2026-12-24',
        ]);
        $expenseTx = Transaction::query()->latest('id')->firstOrFail();

        // Transfer 150k A -> B -> A=410k, B=350k
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $walletA->id,
            'target_wallet_id' => $walletB->id,
            'amount' => 150000,
            'transaction_date' => '2026-12-24',
        ]);
        $transferTx = Transaction::query()->latest('id')->firstOrFail();

        $this->assertSame('410000.00', $walletA->fresh()->balance);
        $this->assertSame('350000.00', $walletB->fresh()->balance);

        // Delete transfer -> A=560k, B=200k
        $this->actingAs($user)->delete(route('transactions.destroy', $transferTx))
            ->assertRedirect(route('transactions.index'));
        $this->assertSame('560000.00', $walletA->fresh()->balance);
        $this->assertSame('200000.00', $walletB->fresh()->balance);

        // Delete expense -> A=600k
        $this->actingAs($user)->delete(route('transactions.destroy', $expenseTx))
            ->assertRedirect(route('transactions.index'));
        $this->assertSame('600000.00', $walletA->fresh()->balance);

        // Delete income -> A=500k
        $this->actingAs($user)->delete(route('transactions.destroy', $incomeTx))
            ->assertRedirect(route('transactions.index'));
        $this->assertSame('500000.00', $walletA->fresh()->balance);
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_transactions_index_filters_by_note_type_wallet_category_and_date_range(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $cash = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'type' => WalletType::Cash]);
        $bank = Wallet::factory()->for($user)->create(['name' => 'BCA', 'type' => WalletType::Bank]);

        $food = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum']);
        $salary = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $cash->id,
            'category_id' => $food->id,
            'amount' => 25000,
            'transaction_date' => '2026-12-10',
            'note' => 'Kopi susu gula aren',
        ]);

        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $bank->id,
            'category_id' => $salary->id,
            'amount' => 5000000,
            'transaction_date' => '2026-12-20',
            'note' => 'Transfer gaji bulanan',
        ]);

        Transaction::factory()->for($user)->transfer($bank)->create([
            'wallet_id' => $cash->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-22',
            'note' => 'Setor tunai ke rekening',
        ]);

        // Search note
        $this->actingAs($user)
            ->get(route('transactions.index', ['search' => 'Kopi susu']))
            ->assertOk()
            ->assertSee('Kopi susu gula aren')
            ->assertDontSee('Transfer gaji bulanan')
            ->assertDontSee('Setor tunai ke rekening');

        // Filter type = income
        $this->actingAs($user)
            ->get(route('transactions.index', ['type' => TransactionType::Income->value]))
            ->assertOk()
            ->assertSee('Transfer gaji bulanan')
            ->assertDontSee('Kopi susu gula aren');

        // Filter wallet_id = bank (should include incoming transfer from cash -> bank!)
        $this->actingAs($user)
            ->get(route('transactions.index', ['wallet_id' => $bank->id]))
            ->assertOk()
            ->assertSee('Transfer gaji bulanan')
            ->assertSee('Setor tunai ke rekening')
            ->assertDontSee('Kopi susu gula aren');

        // Filter category_id = food
        $this->actingAs($user)
            ->get(route('transactions.index', ['category_id' => $food->id]))
            ->assertOk()
            ->assertSee('Kopi susu gula aren')
            ->assertDontSee('Transfer gaji bulanan');

        // Filter custom date range
        $this->actingAs($user)
            ->get(route('transactions.index', [
                'date_preset' => 'custom',
                'date_from' => '2026-12-19',
                'date_to' => '2026-12-21',
            ]))
            ->assertOk()
            ->assertSee('Transfer gaji bulanan')
            ->assertDontSee('Kopi susu gula aren')
            ->assertDontSee('Setor tunai ke rekening');
    }

    public function test_global_quick_add_modal_hydrates_user_wallets_and_categories_and_redirects_back(): void
    {
        $this->seed(DefaultCategorySeeder::class);

        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['name' => 'Dompet Saku', 'balance' => 100000]);
        $expenseCategory = Category::query()->where('type', CategoryType::Expense)->firstOrFail();

        $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Dompet Saku');
        $dashboardResponse->assertSee($expenseCategory->name);

        $storeResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $expenseCategory->id,
            'amount' => 15000,
            'transaction_date' => '2026-12-24',
            'note' => 'Quick Add Test',
            'redirect_to' => '/dashboard',
        ]);

        $storeResponse->assertRedirect('/dashboard');
        $storeResponse->assertSessionHas('success');
        $this->assertSame('85000.00', $wallet->fresh()->balance);
    }

    public function test_formatted_indonesian_amount_and_update_transfer_insufficient_balance_are_handled(): void
    {
        $user = User::factory()->create();
        $walletA = Wallet::factory()->for($user)->create(['balance' => 100000]);
        $walletB = Wallet::factory()->for($user)->create(['balance' => 50000]);
        $expenseCategory = Category::factory()->for($user)->expense()->create();

        // Submit formatted Indonesian string "25.000,50" -> walletA = 74999.50
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCategory->id,
            'amount' => '25.000,50',
            'transaction_date' => '2026-12-24',
            'note' => 'Nominal terformat',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('74999.50', $walletA->fresh()->balance);

        $transaction = Transaction::query()->where('user_id', $user->id)->firstOrFail();

        // Attempt to switch to transfer of 150,000 (exceeds reverted 100,000 balance)
        $this->actingAs($user)
            ->from(route('transactions.index'))
            ->patch(route('transactions.update', $transaction), [
                'type' => TransactionType::Transfer->value,
                'wallet_id' => $walletA->id,
                'target_wallet_id' => $walletB->id,
                'amount' => '150.000',
                'transaction_date' => '2026-12-24',
            ])
            ->assertRedirect(route('transactions.index'))
            ->assertSessionHasErrorsIn('transactionUpdate', ['amount']);

        $this->assertSame('74999.50', $walletA->fresh()->balance);
        $this->assertSame('50000.00', $walletB->fresh()->balance);
    }
}
