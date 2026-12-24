<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BalanceCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_decimal_cent_precision_is_preserved_across_income_expense_transfer_and_delete(): void
    {
        $user = User::factory()->create();
        $walletA = Wallet::factory()->for($user)->create(['balance' => '100.10']);
        $walletB = Wallet::factory()->for($user)->create(['balance' => '0.20']);
        $incomeCat = Category::factory()->for($user)->income()->create();
        $expenseCat = Category::factory()->for($user)->expense()->create();

        // +0.15 income -> 100.25
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Income->value,
            'wallet_id' => $walletA->id,
            'category_id' => $incomeCat->id,
            'amount' => '0.15',
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));
        $this->assertSame('100.25', $walletA->fresh()->balance);

        // -33.33 expense -> 66.92
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCat->id,
            'amount' => '33.33',
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));
        $this->assertSame('66.92', $walletA->fresh()->balance);

        // Transfer 16.92 A -> B -> A=50.00, B=17.12
        $this->actingAs($user)->post(route('wallets.transfer'), [
            'source_wallet_id' => $walletA->id,
            'target_wallet_id' => $walletB->id,
            'amount' => '16.92',
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('wallets.index'));

        $this->assertSame('50.00', $walletA->fresh()->balance);
        $this->assertSame('17.12', $walletB->fresh()->balance);

        $transfer = Transaction::query()->where('type', TransactionType::Transfer)->firstOrFail();
        $this->actingAs($user)->delete(route('transactions.destroy', $transfer))
            ->assertRedirect(route('transactions.index'));

        $this->assertSame('66.92', $walletA->fresh()->balance);
        $this->assertSame('0.20', $walletB->fresh()->balance);
    }

    public function test_updating_transfer_reconciles_old_and_new_target_wallets_and_directions(): void
    {
        $user = User::factory()->create();
        $walletA = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'balance' => 1000000]);
        $walletB = Wallet::factory()->for($user)->create(['name' => 'BCA', 'balance' => 200000]);
        $walletC = Wallet::factory()->for($user)->create(['name' => 'GoPay', 'balance' => 50000]);
        $expenseCat = Category::factory()->for($user)->expense()->create();

        // Transfer 300k: A -> B => A=700k, B=500k, C=50k
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $walletA->id,
            'target_wallet_id' => $walletB->id,
            'amount' => 300000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $transfer = Transaction::query()->firstOrFail();
        $this->assertSame('700000.00', $walletA->fresh()->balance);
        $this->assertSame('500000.00', $walletB->fresh()->balance);

        // 1) Change target wallet from B to C and amount to 250k => A=750k, B=200k, C=300k
        $this->actingAs($user)->patch(route('transactions.update', $transfer), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $walletA->id,
            'target_wallet_id' => $walletC->id,
            'amount' => 250000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('750000.00', $walletA->fresh()->balance);
        $this->assertSame('200000.00', $walletB->fresh()->balance);
        $this->assertSame('300000.00', $walletC->fresh()->balance);

        // 2) Reverse transfer direction: C -> A (100k)
        // Revert A->C (250k): A=1,000,000, C=50,000 -> wait: C=50k cannot send 100k!
        // Send 40k C -> A => A=1,040,000, C=10,000
        $this->actingAs($user)->patch(route('transactions.update', $transfer), [
            'type' => TransactionType::Transfer->value,
            'wallet_id' => $walletC->id,
            'target_wallet_id' => $walletA->id,
            'amount' => 40000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('1040000.00', $walletA->fresh()->balance);
        $this->assertSame('200000.00', $walletB->fresh()->balance);
        $this->assertSame('10000.00', $walletC->fresh()->balance);

        // 3) Convert transfer (C -> A 40k) to Expense on A (120k)
        // Revert C (+40k -> 50k) & A (-40k -> 1,000,000), then A (-120k -> 880,000)
        $this->actingAs($user)->patch(route('transactions.update', $transfer), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $walletA->id,
            'category_id' => $expenseCat->id,
            'amount' => 120000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('880000.00', $walletA->fresh()->balance);
        $this->assertSame('50000.00', $walletC->fresh()->balance);
        $this->assertNull($transfer->fresh()->target_wallet_id);
    }

    public function test_updating_and_deleting_historical_transfer_when_target_wallet_was_deleted(): void
    {
        $user = User::factory()->create();
        $source = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $target = Wallet::factory()->for($user)->create(['balance' => 100000]);
        $expenseCat = Category::factory()->for($user)->expense()->create();

        $this->actingAs($user)->post(route('wallets.transfer'), [
            'source_wallet_id' => $source->id,
            'target_wallet_id' => $target->id,
            'amount' => 150000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('wallets.index'));

        $this->assertSame('350000.00', $source->fresh()->balance);

        // Deleting target sets target_wallet_id = null on the historical transfer
        $this->actingAs($user)->delete(route('wallets.destroy', $target))
            ->assertRedirect(route('wallets.index'));

        $transfer = Transaction::query()->firstOrFail();
        $this->assertNull($transfer->target_wallet_id);

        // Updating it to an expense of 50k reverts old source deduction (+150k -> 500k) and applies -50k -> 450k
        $this->actingAs($user)->patch(route('transactions.update', $transfer), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $source->id,
            'category_id' => $expenseCat->id,
            'amount' => 50000,
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('450000.00', $source->fresh()->balance);
    }

    public function test_normalized_amount_inputs_handle_currency_prefixes_and_reject_non_positive_values(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $category = Category::factory()->for($user)->expense()->create();

        // "Rp 150.000" -> 150000 -> balance 350000.00
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 'Rp 150.000',
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('350000.00', $wallet->fresh()->balance);

        // "1250.50" -> 1250.50 -> balance 348749.50
        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => '1250.50',
            'transaction_date' => '2026-12-24',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('348749.50', $wallet->fresh()->balance);

        foreach (['-5000', '0', 'abc', ''] as $invalidAmount) {
            $this->actingAs($user)
                ->from(route('transactions.index'))
                ->post(route('transactions.store'), [
                    'type' => TransactionType::Expense->value,
                    'wallet_id' => $wallet->id,
                    'category_id' => $category->id,
                    'amount' => $invalidAmount,
                    'transaction_date' => '2026-12-24',
                ])
                ->assertRedirect(route('transactions.index'))
                ->assertSessionHasErrorsIn('transactionStore', ['amount']);
        }

        $this->assertSame('348749.50', $wallet->fresh()->balance);
    }

    public function test_budget_at_exact_limit_shows_tepat_di_batas_and_updating_expense_flashes_warning(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 10:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 2000000]);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Transportasi']);

        Budget::factory()->for($user)->for($category)->create([
            'amount_limit' => 500000,
            'month' => 12,
            'year' => 2026,
        ]);

        // Initial expense 200k (40%, no warning)
        $createResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 200000,
            'transaction_date' => '2026-12-24',
        ]);
        $createResponse->assertSessionMissing('warning');

        $transaction = Transaction::query()->firstOrFail();

        // Update expense to 500k (100%, triggers warning toast)
        $updateResponse = $this->actingAs($user)->patch(route('transactions.update', $transaction), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 500000,
            'transaction_date' => '2026-12-24',
        ]);
        $updateResponse->assertSessionHas('warning');
        $this->assertSame('1500000.00', $wallet->fresh()->balance);

        $budgetPage = $this->actingAs($user)->get(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $budgetPage->assertOk();
        $budgetPage->assertSee('Tepat di Batas');
    }
}
