<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Policies\BudgetPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\WalletPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_wallet_policy_enforces_ownership_across_all_abilities(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $wallet = Wallet::factory()->for($owner)->create();

        $policy = new WalletPolicy;

        $this->assertTrue($policy->viewAny($owner));
        $this->assertTrue($policy->create($owner));
        $this->assertTrue($policy->view($owner, $wallet));
        $this->assertTrue($policy->update($owner, $wallet));
        $this->assertTrue($policy->delete($owner, $wallet));

        $this->assertFalse($policy->view($stranger, $wallet));
        $this->assertFalse($policy->update($stranger, $wallet));
        $this->assertFalse($policy->delete($stranger, $wallet));
    }

    public function test_transaction_policy_enforces_ownership_across_all_abilities(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $wallet = Wallet::factory()->for($owner)->create();
        $category = Category::factory()->for($owner)->expense()->create();
        $transaction = Transaction::factory()->for($owner)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
        ]);

        $policy = new TransactionPolicy;

        $this->assertTrue($policy->viewAny($owner));
        $this->assertTrue($policy->create($owner));
        $this->assertTrue($policy->view($owner, $transaction));
        $this->assertTrue($policy->update($owner, $transaction));
        $this->assertTrue($policy->delete($owner, $transaction));

        $this->assertFalse($policy->view($stranger, $transaction));
        $this->assertFalse($policy->update($stranger, $transaction));
        $this->assertFalse($policy->delete($stranger, $transaction));
    }

    public function test_category_policy_protects_system_defaults_and_other_users_categories(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $systemDefault = Category::factory()->default()->expense()->create();
        $customCategory = Category::factory()->for($owner)->expense()->create();

        $policy = new CategoryPolicy;

        $this->assertTrue($policy->viewAny($owner));
        $this->assertTrue($policy->create($owner));

        // Both users can view system default, neither can update or delete it
        $this->assertTrue($policy->view($owner, $systemDefault));
        $this->assertTrue($policy->view($stranger, $systemDefault));
        $this->assertFalse($policy->update($owner, $systemDefault));
        $this->assertFalse($policy->delete($owner, $systemDefault));

        // Only owner can view/update/delete custom category
        $this->assertTrue($policy->view($owner, $customCategory));
        $this->assertTrue($policy->update($owner, $customCategory));
        $this->assertTrue($policy->delete($owner, $customCategory));

        $this->assertFalse($policy->view($stranger, $customCategory));
        $this->assertFalse($policy->update($stranger, $customCategory));
        $this->assertFalse($policy->delete($stranger, $customCategory));
    }

    public function test_budget_policy_enforces_ownership_across_all_abilities(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $category = Category::factory()->for($owner)->expense()->create();
        $budget = Budget::factory()->for($owner)->for($category)->create([
            'month' => 12,
            'year' => 2026,
        ]);

        $policy = new BudgetPolicy;

        $this->assertTrue($policy->viewAny($owner));
        $this->assertTrue($policy->create($owner));
        $this->assertTrue($policy->view($owner, $budget));
        $this->assertTrue($policy->update($owner, $budget));
        $this->assertTrue($policy->delete($owner, $budget));

        $this->assertFalse($policy->view($stranger, $budget));
        $this->assertFalse($policy->update($stranger, $budget));
        $this->assertFalse($policy->delete($stranger, $budget));
    }

    public function test_update_requests_deny_unauthorized_users_with_forbidden_even_with_invalid_payload(): void
    {
        $attacker = User::factory()->create();
        $victim = User::factory()->create();

        $victimWallet = Wallet::factory()->for($victim)->create();
        $victimCategory = Category::factory()->for($victim)->expense()->create();
        $victimTransaction = Transaction::factory()->for($victim)->expense()->create([
            'wallet_id' => $victimWallet->id,
            'category_id' => $victimCategory->id,
            'amount' => 50000,
        ]);
        $victimBudget = Budget::factory()->for($victim)->for($victimCategory)->create([
            'amount_limit' => 500000,
            'month' => 12,
            'year' => 2026,
        ]);

        // Invalid payload against another user's wallet must return 403, not 302 validation error
        $this->actingAs($attacker)
            ->patch(route('wallets.update', $victimWallet), ['name' => ''])
            ->assertForbidden();

        // Invalid payload against another user's custom category must return 403
        $this->actingAs($attacker)
            ->patch(route('categories.update', $victimCategory), ['name' => ''])
            ->assertForbidden();

        // Invalid payload against another user's transaction must return 403
        $this->actingAs($attacker)
            ->patch(route('transactions.update', $victimTransaction), ['amount' => -100])
            ->assertForbidden();

        // Invalid payload against another user's budget must return 403
        $this->actingAs($attacker)
            ->patch(route('budgets.update', $victimBudget), ['amount_limit' => 0])
            ->assertForbidden();
    }

    public function test_transaction_store_rejects_foreign_category_with_mismatched_type_as_forbidden(): void
    {
        $attacker = User::factory()->create();
        $victim = User::factory()->create();

        $attackerWallet = Wallet::factory()->for($attacker)->create(['balance' => 100000]);
        $victimIncomeCategory = Category::factory()->for($victim)->income()->create(['name' => 'Gaji Rahasia']);

        $this->actingAs($attacker)
            ->post(route('transactions.store'), [
                'type' => TransactionType::Expense->value,
                'wallet_id' => $attackerWallet->id,
                'category_id' => $victimIncomeCategory->id,
                'amount' => 25000,
                'transaction_date' => '2026-12-24',
            ])
            ->assertForbidden();

        $this->assertSame('100000.00', $attackerWallet->fresh()->balance);
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_copy_previous_budgets_is_isolated_to_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $otherCategory = Category::factory()->for($otherUser)->expense()->create(['name' => 'Privat']);
        Budget::factory()->for($otherUser)->for($otherCategory)->create([
            'amount_limit' => 900000,
            'month' => 11,
            'year' => 2026,
        ]);

        $response = $this->actingAs($user)->post(route('budgets.copy-previous'), [
            'month' => 12,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $response->assertSessionHas('info');
        $this->assertSame(0, Budget::query()->where('user_id', $user->id)->count());
    }

    public function test_transaction_redirect_target_blocks_open_redirects(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $category = Category::factory()->for($user)->expense()->create(['type' => CategoryType::Expense]);

        $unsafeTargets = [
            'https://evil.example.com/phish',
            '//evil.example.com',
            '/\\evil.example.com',
            "/dashboard\r\nLocation: https://evil.example.com",
        ];

        foreach ($unsafeTargets as $unsafeTarget) {
            $response = $this->actingAs($user)->post(route('transactions.store'), [
                'type' => TransactionType::Expense->value,
                'wallet_id' => $wallet->id,
                'category_id' => $category->id,
                'amount' => 10000,
                'transaction_date' => '2026-12-24',
                'redirect_to' => $unsafeTarget,
            ]);

            $response->assertRedirect(route('transactions.index'));
        }
    }
}
