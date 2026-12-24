<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_guests_are_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboard_aggregates_balances_monthly_summary_and_isolates_user_data(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 11:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $otherUser = User::factory()->create(['currency' => 'IDR']);

        $walletA = Wallet::factory()->for($user)->create(['name' => 'BCA Utama', 'balance' => 1500000]);
        $walletB = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'balance' => 500000]);

        $incomeCategory = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);
        $expenseCategory = Category::factory()->for($user)->expense()->create(['name' => 'Makan']);

        // Current month transactions
        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $walletA->id,
            'category_id' => $incomeCategory->id,
            'amount' => 3000000,
            'transaction_date' => '2026-12-10',
            'note' => 'Gaji Desember',
        ]);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $walletB->id,
            'category_id' => $expenseCategory->id,
            'amount' => 750000,
            'transaction_date' => '2026-12-24',
            'note' => 'Belanja Bulanan',
        ]);

        // Transfer in current month must not count toward monthly income/expense totals
        Transaction::factory()->for($user)->transfer($walletB)->create([
            'wallet_id' => $walletA->id,
            'amount' => 250000,
            'transaction_date' => '2026-12-22',
            'note' => 'Tarik Tunai',
        ]);

        // Previous month transactions must be excluded from current month totals
        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $walletA->id,
            'category_id' => $incomeCategory->id,
            'amount' => 999000,
            'transaction_date' => '2026-11-28',
            'note' => 'Bonus November',
        ]);

        // Another user's wallet and transaction must never leak
        $otherWallet = Wallet::factory()->for($otherUser)->create(['name' => 'Dompet Rahasia', 'balance' => 8888000]);
        $otherCategory = Category::factory()->for($otherUser)->expense()->create();
        Transaction::factory()->for($otherUser)->expense()->create([
            'wallet_id' => $otherWallet->id,
            'category_id' => $otherCategory->id,
            'amount' => 777000,
            'transaction_date' => '2026-12-24',
            'note' => 'Transaksi Rahasia User Lain',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalBalance', 2000000.0);
        $response->assertViewHas('monthlySummary', [
            'income' => 3000000.0,
            'expense' => 750000.0,
            'net' => 2250000.0,
        ]);

        $response->assertSee('Rp 2.000.000');
        $response->assertSee('Rp 3.000.000');
        $response->assertSee('Rp 750.000');
        $response->assertSee('Belanja Bulanan');
        $response->assertSee('Gaji Desember');
        $response->assertSee('dashboardAnalytics(', false);
        $response->assertSee('togglePrivacy()', false);

        $response->assertDontSee('Transaksi Rahasia User Lain');
        $response->assertDontSee('Rp 8.888.000');
    }

    public function test_editing_or_deleting_transaction_from_dashboard_redirects_back_to_dashboard(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 500000]);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Makan']);

        $transaction = Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
            'note' => 'Sarapan',
        ]);

        $updateResponse = $this->actingAs($user)->patch(route('transactions.update', $transaction), [
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 75000,
            'transaction_date' => now()->toDateString(),
            'note' => 'Sarapan Spesial',
            'redirect_to' => '/dashboard',
        ]);

        $updateResponse->assertRedirect('/dashboard');
        $this->assertSame('475000.00', $wallet->fresh()->balance);

        $deleteResponse = $this->actingAs($user)->delete(route('transactions.destroy', $transaction), [
            'redirect_to' => '/dashboard',
        ]);

        $deleteResponse->assertRedirect('/dashboard');
        $this->assertSame('550000.00', $wallet->fresh()->balance);
    }

    public function test_dashboard_builds_weekly_and_monthly_cashflow_and_expense_category_breakdown(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 11:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 1000000]);
        $incomeCategory = Category::factory()->for($user)->income()->create(['name' => 'Freelance']);

        $food = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum', 'color' => '#10B981']);
        $transport = Category::factory()->for($user)->expense()->create(['name' => 'Transportasi', 'color' => '#0EA5E9']);

        // Inside 7-day window (2026-12-18 .. 2026-12-24)
        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $incomeCategory->id,
            'amount' => 500000,
            'transaction_date' => '2026-12-20',
        ]);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $food->id,
            'amount' => 300000,
            'transaction_date' => '2026-12-24',
        ]);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $transport->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-19',
        ]);

        // Inside 6-month window (October 2026) but outside 7-day window
        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $incomeCategory->id,
            'amount' => 1200000,
            'transaction_date' => '2026-10-15',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();

        $cashflow = $response->viewData('cashflowSeries');
        $this->assertTrue($cashflow['weekly']['hasData']);
        $this->assertCount(7, $cashflow['weekly']['labels']);
        $this->assertSame(500000.0, array_sum($cashflow['weekly']['income']));
        $this->assertSame(400000.0, array_sum($cashflow['weekly']['expense']));

        $this->assertTrue($cashflow['monthly']['hasData']);
        $this->assertCount(6, $cashflow['monthly']['labels']);
        $this->assertSame(1700000.0, array_sum($cashflow['monthly']['income']));
        $this->assertSame(400000.0, array_sum($cashflow['monthly']['expense']));

        $categories = $response->viewData('expenseByCategory');
        $this->assertCount(2, $categories);
        $this->assertSame('Makan & Minum', $categories[0]['name']);
        $this->assertSame(300000.0, $categories[0]['amount']);
        $this->assertSame(75.0, $categories[0]['percentage']);

        $this->assertSame('Transportasi', $categories[1]['name']);
        $this->assertSame(100000.0, $categories[1]['amount']);
        $this->assertSame(25.0, $categories[1]['percentage']);
    }

    public function test_dashboard_groups_more_than_six_expense_categories_into_other(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 11:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 1000000]);

        foreach (range(1, 7) as $index) {
            $category = Category::factory()->for($user)->expense()->create([
                'name' => "Kategori {$index}",
            ]);

            Transaction::factory()->for($user)->expense()->create([
                'wallet_id' => $wallet->id,
                'category_id' => $category->id,
                'amount' => $index * 10000,
                'transaction_date' => '2026-12-24',
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();

        $categories = $response->viewData('expenseByCategory');
        $this->assertCount(6, $categories);
        $this->assertSame('Kategori 7', $categories[0]['name']);
        $this->assertSame('Kategori Lainnya', $categories[5]['name']);
        $this->assertSame(30000.0, $categories[5]['amount']);
    }

    public function test_dashboard_limits_recent_transactions_and_avoids_n_plus_one_queries(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 11:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['name' => 'GoPay']);
        $target = Wallet::factory()->for($user)->create(['name' => 'BCA']);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Kopi']);

        foreach (range(1, 12) as $i) {
            Transaction::factory()->for($user)->create([
                'wallet_id' => $wallet->id,
                'target_wallet_id' => $i === 12 ? $target->id : null,
                'category_id' => $i === 12 ? null : $category->id,
                'type' => $i === 12 ? TransactionType::Transfer : TransactionType::Expense,
                'amount' => $i * 5000,
                'transaction_date' => Carbon::parse('2026-12-01')->addDays($i)->toDateString(),
                'note' => "Catatan Urut {$i}",
            ]);
        }

        $wasPreventingLazyLoading = Model::preventsLazyLoading();
        Model::preventLazyLoading(true);
        DB::flushQueryLog();
        DB::enableQueryLog();

        try {
            $response = $this->actingAs($user)->get(route('dashboard'));
        } finally {
            $queryCount = count(DB::getQueryLog());
            DB::disableQueryLog();
            Model::preventLazyLoading($wasPreventingLazyLoading);
        }

        $response->assertOk();
        $recent = $response->viewData('recentTransactions');
        $this->assertCount(8, $recent);
        $this->assertSame('Catatan Urut 12', $recent->first()->note);
        $this->assertSame('Catatan Urut 5', $recent->last()->note);

        $response->assertSee('Catatan Urut 12');
        $response->assertDontSee('Catatan Urut 4');
        $response->assertSee('open-transaction-detail', false);
        $response->assertSee('open-transaction-edit', false);
        $response->assertSee(route('transactions.index'), false);

        $this->assertLessThanOrEqual(16, $queryCount);
    }

    public function test_dashboard_renders_clean_empty_states_for_new_user(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Total Saldo Gabungan (0 Dompet)');
        $response->assertSee('Rp 0');
        $response->assertSee('Belum ada pengeluaran bulan ini');
        $response->assertSee('Belum ada transaksi tercatat');
        $response->assertSee('Catat Transaksi Pertama');
        $response->assertSee('Atur Anggaran');
    }

    public function test_dashboard_surfaces_monthly_budget_warnings_when_approaching_or_exceeding_limit(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-24 11:00:00'));

        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['balance' => 3000000]);
        $food = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum']);

        Budget::factory()->for($user)->create([
            'category_id' => $food->id,
            'amount_limit' => 1000000,
            'month' => 12,
            'year' => 2026,
        ]);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $food->id,
            'amount' => 850000,
            'transaction_date' => '2026-12-24',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Pemantauan Anggaran');
        $response->assertSee('1 Peringatan Limit');
        $response->assertSee('Makan &amp; Minum', false);
        $response->assertSee('85,0%');
        $response->assertSee('Mendekati Batas');
    }
}
