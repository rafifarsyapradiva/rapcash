<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\TransactionType;
use App\Enums\WalletType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\DefaultCategorySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_expected_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id',
            'name',
            'email',
            'password',
            'avatar',
            'currency',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('wallets', [
            'id',
            'user_id',
            'name',
            'type',
            'balance',
            'icon',
            'color',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('categories', [
            'id',
            'user_id',
            'name',
            'type',
            'icon',
            'color',
            'is_default',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('transactions', [
            'id',
            'user_id',
            'wallet_id',
            'target_wallet_id',
            'category_id',
            'type',
            'amount',
            'transaction_date',
            'note',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('budgets', [
            'id',
            'user_id',
            'category_id',
            'amount_limit',
            'month',
            'year',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_models_apply_expected_defaults_and_casts(): void
    {
        $user = User::factory()->create();
        $this->assertSame('IDR', $user->currency);

        $wallet = Wallet::factory()->for($user)->create([
            'type' => WalletType::Bank,
            'balance' => 150000.5,
        ]);

        $this->assertSame(WalletType::Bank, $wallet->type);
        $this->assertSame('150000.50', $wallet->balance);

        $defaultWallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Tunai',
        ]);
        $defaultWallet->refresh();
        $this->assertSame(WalletType::Cash, $defaultWallet->type);
        $this->assertSame('0.00', $defaultWallet->balance);

        $category = Category::factory()->for($user)->expense()->create();
        $this->assertSame(CategoryType::Expense, $category->type);
        $this->assertFalse($category->is_default);

        $transaction = Transaction::factory()->for($user)->for($wallet)->for($category)->create([
            'type' => TransactionType::Expense,
            'amount' => 25000,
            'transaction_date' => '2026-12-24',
        ]);
        $this->assertSame(TransactionType::Expense, $transaction->type);
        $this->assertSame('25000.00', $transaction->amount);
        $this->assertInstanceOf(Carbon::class, $transaction->transaction_date);
        $this->assertSame('2026-12-24', $transaction->transaction_date->toDateString());

        $budget = Budget::factory()->for($user)->for($category)->create([
            'amount_limit' => 1500000,
            'month' => 12,
            'year' => 2026,
        ]);
        $this->assertSame('1500000.00', $budget->amount_limit);
        $this->assertSame(12, $budget->month);
        $this->assertSame(2026, $budget->year);
    }

    public function test_eloquent_relationships_and_available_category_scope_work(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $sourceWallet = Wallet::factory()->for($user)->create();
        $targetWallet = Wallet::factory()->for($user)->create();

        $systemCategory = Category::factory()->default()->expense()->create();
        $userCategory = Category::factory()->for($user)->expense()->create();
        $otherCategory = Category::factory()->for($otherUser)->expense()->create();

        $transfer = Transaction::factory()->for($user)->create([
            'wallet_id' => $sourceWallet->id,
            'target_wallet_id' => $targetWallet->id,
            'category_id' => null,
            'type' => TransactionType::Transfer,
            'amount' => 50000,
        ]);

        $expense = Transaction::factory()->for($user)->create([
            'wallet_id' => $sourceWallet->id,
            'target_wallet_id' => null,
            'category_id' => $userCategory->id,
            'type' => TransactionType::Expense,
            'amount' => 15000,
        ]);

        $budget = Budget::factory()->for($user)->for($userCategory)->create([
            'month' => 12,
            'year' => 2026,
        ]);

        $this->assertCount(2, $user->wallets);
        $this->assertCount(1, $user->categories);
        $this->assertCount(2, $user->transactions);
        $this->assertCount(1, $user->budgets);

        $this->assertTrue($sourceWallet->transactions->contains($transfer));
        $this->assertTrue($sourceWallet->transactions->contains($expense));
        $this->assertTrue($targetWallet->incomingTransfers->contains($transfer));

        $this->assertTrue($transfer->wallet->is($sourceWallet));
        $this->assertTrue($transfer->targetWallet->is($targetWallet));
        $this->assertNull($transfer->category);

        $this->assertTrue($expense->category->is($userCategory));
        $this->assertTrue($userCategory->transactions->contains($expense));
        $this->assertTrue($userCategory->budgets->contains($budget));
        $this->assertTrue($budget->user->is($user));
        $this->assertTrue($budget->category->is($userCategory));

        $availableCategories = Category::availableFor($user)->get();
        $this->assertTrue($availableCategories->contains($systemCategory));
        $this->assertTrue($availableCategories->contains($userCategory));
        $this->assertFalse($availableCategories->contains($otherCategory));
    }

    public function test_foreign_key_delete_behaviors_and_budget_uniqueness_are_enforced(): void
    {
        $user = User::factory()->create();
        $sourceWallet = Wallet::factory()->for($user)->create();
        $targetWallet = Wallet::factory()->for($user)->create();
        $category = Category::factory()->for($user)->expense()->create();

        $transaction = Transaction::factory()->for($user)->create([
            'wallet_id' => $sourceWallet->id,
            'target_wallet_id' => $targetWallet->id,
            'category_id' => $category->id,
            'type' => TransactionType::Transfer,
        ]);

        $category->delete();
        $targetWallet->delete();

        $transaction->refresh();
        $this->assertNull($transaction->category_id);
        $this->assertNull($transaction->target_wallet_id);

        $sourceWallet->delete();
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);

        $budgetCategory = Category::factory()->for($user)->expense()->create();
        Budget::factory()->for($user)->for($budgetCategory)->create([
            'month' => 12,
            'year' => 2026,
        ]);

        $this->expectException(QueryException::class);
        Budget::factory()->for($user)->for($budgetCategory)->create([
            'month' => 12,
            'year' => 2026,
        ]);
    }

    public function test_default_category_seeder_is_idempotent_and_seeds_prd_categories(): void
    {
        $this->seed(DefaultCategorySeeder::class);
        $this->seed(DefaultCategorySeeder::class);

        $this->assertSame(13, Category::query()->whereNull('user_id')->where('is_default', true)->count());
        $this->assertSame(5, Category::query()->whereNull('user_id')->where('type', CategoryType::Income)->count());
        $this->assertSame(8, Category::query()->whereNull('user_id')->where('type', CategoryType::Expense)->count());

        $this->assertDatabaseHas('categories', [
            'user_id' => null,
            'name' => 'Gaji',
            'type' => CategoryType::Income->value,
            'is_default' => true,
        ]);

        $this->assertDatabaseHas('categories', [
            'user_id' => null,
            'name' => 'Makan & Minum',
            'type' => CategoryType::Expense->value,
            'is_default' => true,
        ]);
    }
}
