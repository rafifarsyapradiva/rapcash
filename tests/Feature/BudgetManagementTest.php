<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\DefaultCategorySeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BudgetManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_guests_are_redirected_from_budget_routes(): void
    {
        $budget = Budget::factory()->create();

        $this->get('/budgets')->assertRedirect(route('login'));
        $this->post('/budgets', [])->assertRedirect(route('login'));
        $this->patch("/budgets/{$budget->id}", [])->assertRedirect(route('login'));
        $this->delete("/budgets/{$budget->id}")->assertRedirect(route('login'));
        $this->post('/budgets/copy-previous', [])->assertRedirect(route('login'));
    }

    public function test_user_can_create_update_and_delete_monthly_budget_with_expense_categories(): void
    {
        $this->seed(DefaultCategorySeeder::class);

        $user = User::factory()->create(['currency' => 'IDR']);
        $defaultExpense = Category::query()
            ->whereNull('user_id')
            ->where('type', 'expense')
            ->firstOrFail();

        $storeResponse = $this->actingAs($user)->post(route('budgets.store'), [
            'category_id' => $defaultExpense->id,
            'amount_limit' => 1500000,
            'month' => 12,
            'year' => 2026,
        ]);

        $storeResponse->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $storeResponse->assertSessionHas('success');

        $budget = Budget::query()
            ->where('user_id', $user->id)
            ->where('category_id', $defaultExpense->id)
            ->where('month', 12)
            ->where('year', 2026)
            ->firstOrFail();

        $this->assertSame('1500000.00', $budget->amount_limit);

        $updateResponse = $this->actingAs($user)->patch(route('budgets.update', $budget), [
            'amount_limit' => 2000000,
            'month' => 12,
            'year' => 2026,
        ]);

        $updateResponse->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $updateResponse->assertSessionHas('success');
        $this->assertSame('2000000.00', $budget->fresh()->amount_limit);

        $deleteResponse = $this->actingAs($user)->delete(route('budgets.destroy', $budget), [
            'month' => 12,
            'year' => 2026,
        ]);

        $deleteResponse->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
    }

    public function test_budget_validation_rejects_income_categories_other_users_categories_and_duplicates(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $incomeCategory = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);
        $expenseCategory = Category::factory()->for($user)->expense()->create(['name' => 'Makan']);
        $otherExpenseCategory = Category::factory()->for($otherUser)->expense()->create(['name' => 'Rahasia']);

        Budget::factory()->for($user)->create([
            'category_id' => $expenseCategory->id,
            'amount_limit' => 1000000,
            'month' => 12,
            'year' => 2026,
        ]);

        // Income category rejected
        $this->actingAs($user)
            ->from(route('budgets.index', ['month' => 12, 'year' => 2026]))
            ->post(route('budgets.store'), [
                'category_id' => $incomeCategory->id,
                'amount_limit' => 500000,
                'month' => 12,
                'year' => 2026,
            ])
            ->assertSessionHasErrorsIn('budgetStore', ['category_id']);

        // Other user's category rejected
        $this->actingAs($user)
            ->from(route('budgets.index', ['month' => 12, 'year' => 2026]))
            ->post(route('budgets.store'), [
                'category_id' => $otherExpenseCategory->id,
                'amount_limit' => 500000,
                'month' => 12,
                'year' => 2026,
            ])
            ->assertSessionHasErrorsIn('budgetStore', ['category_id']);

        // Duplicate category+month+year rejected
        $this->actingAs($user)
            ->from(route('budgets.index', ['month' => 12, 'year' => 2026]))
            ->post(route('budgets.store'), [
                'category_id' => $expenseCategory->id,
                'amount_limit' => 1200000,
                'month' => 12,
                'year' => 2026,
            ])
            ->assertSessionHasErrorsIn('budgetStore', ['category_id']);
    }

    public function test_user_cannot_update_or_delete_another_users_budget(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherCategory = Category::factory()->for($otherUser)->expense()->create();
        $otherBudget = Budget::factory()->for($otherUser)->create([
            'category_id' => $otherCategory->id,
            'amount_limit' => 750000,
            'month' => 12,
            'year' => 2026,
        ]);

        $this->actingAs($user)->patch(route('budgets.update', $otherBudget), [
            'amount_limit' => 999999,
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('budgets.destroy', $otherBudget))
            ->assertForbidden();

        $this->assertSame('750000.00', $otherBudget->fresh()->amount_limit);
    }

    public function test_budget_index_calculates_safe_warning_and_exceeded_statuses_without_n_plus_one(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 10:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $otherUser = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 10000000]);

        $safeCat = Category::factory()->for($user)->expense()->create(['name' => 'Transportasi']);
        $warningCat = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum']);
        $exceededCat = Category::factory()->for($user)->expense()->create(['name' => 'Belanja Harian']);

        Budget::factory()->for($user)->create([
            'category_id' => $safeCat->id,
            'amount_limit' => 1000000,
            'month' => 12,
            'year' => 2026,
        ]);
        Budget::factory()->for($user)->create([
            'category_id' => $warningCat->id,
            'amount_limit' => 1000000,
            'month' => 12,
            'year' => 2026,
        ]);
        Budget::factory()->for($user)->create([
            'category_id' => $exceededCat->id,
            'amount_limit' => 500000,
            'month' => 12,
            'year' => 2026,
        ]);

        // Safe: 400k / 1M (40%)
        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $safeCat->id,
            'amount' => 400000,
            'transaction_date' => '2026-12-05',
        ]);

        // Warning: 850k / 1M (85%)
        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $warningCat->id,
            'amount' => 850000,
            'transaction_date' => '2026-12-12',
        ]);

        // Exceeded: 650k / 500k (130%)
        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $exceededCat->id,
            'amount' => 650000,
            'transaction_date' => '2026-12-20',
        ]);

        // Previous month expense must not affect December budget
        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $safeCat->id,
            'amount' => 900000,
            'transaction_date' => '2026-11-28',
        ]);

        // Other user's budget & expense must never leak
        $otherCat = Category::factory()->for($otherUser)->expense()->create(['name' => 'Anggaran Rahasia']);
        Budget::factory()->for($otherUser)->create([
            'category_id' => $otherCat->id,
            'amount_limit' => 999000,
            'month' => 12,
            'year' => 2026,
        ]);

        $wasPreventingLazyLoading = Model::preventsLazyLoading();
        Model::preventLazyLoading(true);
        DB::flushQueryLog();
        DB::enableQueryLog();

        try {
            $response = $this->actingAs($user)->get(route('budgets.index', ['month' => 12, 'year' => 2026]));
        } finally {
            $queryCount = count(DB::getQueryLog());
            DB::disableQueryLog();
            Model::preventLazyLoading($wasPreventingLazyLoading);
        }

        $response->assertOk();
        $budgets = collect($response->viewData('budgetItems'))->keyBy('categoryName');

        $this->assertSame('safe', $budgets['Transportasi']['status']);
        $this->assertSame(40.0, $budgets['Transportasi']['percentage']);
        $this->assertSame(600000.0, $budgets['Transportasi']['remaining']);

        $this->assertSame('warning', $budgets['Makan & Minum']['status']);
        $this->assertSame(85.0, $budgets['Makan & Minum']['percentage']);
        $this->assertSame(150000.0, $budgets['Makan & Minum']['remaining']);

        $this->assertSame('exceeded', $budgets['Belanja Harian']['status']);
        $this->assertSame(130.0, $budgets['Belanja Harian']['percentage']);
        $this->assertSame(150000.0, $budgets['Belanja Harian']['overAmount']);

        $response->assertSee('Mendekati Batas');
        $response->assertSee('Melebihi Batas');
        $response->assertSee('Aman');
        $response->assertDontSee('Anggaran Rahasia');
        $this->assertLessThanOrEqual(12, $queryCount);
    }

    public function test_user_can_copy_budgets_from_previous_month_without_overwriting_existing(): void
    {
        $user = User::factory()->create();
        $catA = Category::factory()->for($user)->expense()->create(['name' => 'Makan']);
        $catB = Category::factory()->for($user)->expense()->create(['name' => 'Transport']);

        // November budgets
        Budget::factory()->for($user)->create([
            'category_id' => $catA->id,
            'amount_limit' => 1000000,
            'month' => 11,
            'year' => 2026,
        ]);
        Budget::factory()->for($user)->create([
            'category_id' => $catB->id,
            'amount_limit' => 500000,
            'month' => 11,
            'year' => 2026,
        ]);

        // December already has catA with a different limit
        Budget::factory()->for($user)->create([
            'category_id' => $catA->id,
            'amount_limit' => 1500000,
            'month' => 12,
            'year' => 2026,
        ]);

        $response = $this->actingAs($user)->post(route('budgets.copy-previous'), [
            'month' => 12,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $catA->id,
            'amount_limit' => 1500000.00,
            'month' => 12,
            'year' => 2026,
        ]);

        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $catB->id,
            'amount_limit' => 500000.00,
            'month' => 12,
            'year' => 2026,
        ]);
    }

    public function test_recording_expense_reaching_budget_threshold_flashes_warning_toast(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 10:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 2000000]);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Kopi']);

        Budget::factory()->for($user)->create([
            'category_id' => $category->id,
            'amount_limit' => 100000,
            'month' => 12,
            'year' => 2026,
        ]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 85000,
            'transaction_date' => '2026-12-24',
            'note' => 'Kopi literan',
            'redirect_to' => '/transactions',
        ]);

        $response->assertRedirect('/transactions');
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning');
    }
}
