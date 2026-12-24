<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Enums\WalletType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class TransactionExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_and_policy_denial_returns_forbidden(): void
    {
        $this->get(route('transactions.export'))
            ->assertRedirect(route('login'));

        $user = User::factory()->create();

        Gate::before(static fn () => false);

        $this->actingAs($user)
            ->get(route('transactions.export'))
            ->assertForbidden();
    }

    public function test_export_returns_utf8_bom_csv_with_expected_headers_and_structured_rows(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $cash = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'type' => WalletType::Cash]);
        $bank = Wallet::factory()->for($user)->create(['name' => 'BCA Utama', 'type' => WalletType::Bank]);
        $food = Category::factory()->for($user)->expense()->create(['name' => 'Makan & Minum']);
        $salary = Category::factory()->for($user)->income()->create(['name' => 'Gaji']);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $cash->id,
            'category_id' => $food->id,
            'amount' => 45500.50,
            'transaction_date' => '2026-12-20',
            'note' => 'Makan siang, ayam bakar',
        ]);

        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $bank->id,
            'category_id' => $salary->id,
            'amount' => 5000000,
            'transaction_date' => '2026-12-21',
            'note' => 'Gaji Desember',
        ]);

        Transaction::factory()->for($user)->transfer($bank)->create([
            'wallet_id' => $cash->id,
            'amount' => 250000,
            'transaction_date' => '2026-12-22',
            'note' => 'Setor tunai',
        ]);

        $response = $this->actingAs($user)->get(route('transactions.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment;', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('.csv', (string) $response->headers->get('Content-Disposition'));

        $raw = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $raw);

        $rows = $this->parseCsvRows($raw);

        $this->assertSame([
            ['Tanggal', 'Tipe', 'Kategori', 'Dompet Asal', 'Dompet Tujuan', 'Nominal', 'Mata Uang', 'Catatan'],
            ['2026-12-22', 'Transfer', 'Transfer', 'Tunai', 'BCA Utama', '250000.00', 'IDR', 'Setor tunai'],
            ['2026-12-21', 'Pemasukan', 'Gaji', 'BCA Utama', '', '5000000.00', 'IDR', 'Gaji Desember'],
            ['2026-12-20', 'Pengeluaran', 'Makan & Minum', 'Tunai', '', '45500.50', 'IDR', 'Makan siang, ayam bakar'],
        ], $rows);
    }

    public function test_export_isolates_user_data_and_applies_all_active_filters_consistently(): void
    {
        $user = User::factory()->create(['currency' => 'USD']);
        $otherUser = User::factory()->create(['currency' => 'IDR']);

        $cash = Wallet::factory()->for($user)->create(['name' => 'Cash']);
        $bank = Wallet::factory()->for($user)->create(['name' => 'Bank']);
        $food = Category::factory()->for($user)->expense()->create(['name' => 'Food']);
        $salary = Category::factory()->for($user)->income()->create(['name' => 'Salary']);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $cash->id,
            'category_id' => $food->id,
            'amount' => 12.50,
            'transaction_date' => '2026-12-10',
            'note' => 'Morning coffee',
        ]);

        Transaction::factory()->for($user)->income()->create([
            'wallet_id' => $bank->id,
            'category_id' => $salary->id,
            'amount' => 2500,
            'transaction_date' => '2026-12-20',
            'note' => 'Monthly salary',
        ]);

        Transaction::factory()->for($user)->transfer($bank)->create([
            'wallet_id' => $cash->id,
            'amount' => 100,
            'transaction_date' => '2026-12-22',
            'note' => 'Cash deposit',
        ]);

        // Another user's matching transaction must never appear in export
        $otherWallet = Wallet::factory()->for($otherUser)->create(['name' => 'Secret Wallet']);
        $otherCategory = Category::factory()->for($otherUser)->expense()->create(['name' => 'Secret Cat']);
        Transaction::factory()->for($otherUser)->expense()->create([
            'wallet_id' => $otherWallet->id,
            'category_id' => $otherCategory->id,
            'amount' => 999999,
            'transaction_date' => '2026-12-10',
            'note' => 'Morning coffee secret',
        ]);

        // Search filter
        $rowsSearch = $this->parseCsvRows(
            $this->actingAs($user)
                ->get(route('transactions.export', ['search' => 'Morning coffee']))
                ->assertOk()
                ->streamedContent()
        );
        $this->assertCount(2, $rowsSearch);
        $this->assertSame('Morning coffee', $rowsSearch[1][7]);

        // Wallet filter includes incoming transfer to target_wallet_id
        $rowsWallet = $this->parseCsvRows(
            $this->actingAs($user)
                ->get(route('transactions.export', ['wallet_id' => $bank->id]))
                ->assertOk()
                ->streamedContent()
        );
        $this->assertCount(3, $rowsWallet);
        $this->assertSame(['Cash deposit', 'Monthly salary'], [$rowsWallet[1][7], $rowsWallet[2][7]]);

        // Combined type + category + custom date range
        $rowsFiltered = $this->parseCsvRows(
            $this->actingAs($user)
                ->get(route('transactions.export', [
                    'type' => TransactionType::Income->value,
                    'category_id' => $salary->id,
                    'date_preset' => 'custom',
                    'date_from' => '2026-12-15',
                    'date_to' => '2026-12-21',
                ]))
                ->assertOk()
                ->streamedContent()
        );
        $this->assertCount(2, $rowsFiltered);
        $this->assertSame('Monthly salary', $rowsFiltered[1][7]);
        $this->assertSame('USD', $rowsFiltered[1][6]);
    }

    public function test_export_sanitizes_csv_formula_injection_payloads(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['name' => '+DompetFormula']);
        $category = Category::factory()->for($user)->expense()->create(['name' => '@KategoriBerbahaya']);

        $payloads = [
            '=SUM(A1:A2)',
            '+cmd|\'/C calc\'!A0',
            '-1+1',
            '@import("evil")',
            "\t=1+1",
            "\r=2+2",
            '  =HYPERLINK("http://evil.test","click")',
        ];

        foreach ($payloads as $index => $payload) {
            Transaction::factory()->for($user)->expense()->create([
                'wallet_id' => $wallet->id,
                'category_id' => $category->id,
                'amount' => 1000 + $index,
                'transaction_date' => '2026-12-24',
                'note' => $payload,
            ]);
        }

        $rows = $this->parseCsvRows(
            $this->actingAs($user)
                ->get(route('transactions.export'))
                ->assertOk()
                ->streamedContent()
        );

        $this->assertCount(count($payloads) + 1, $rows);

        $exportedNotes = array_map(static fn (array $row): string => $row[7], array_slice($rows, 1));
        foreach (array_reverse($payloads) as $i => $originalPayload) {
            $this->assertSame("'".$originalPayload, $exportedNotes[$i]);
        }

        $this->assertSame("'+DompetFormula", $rows[1][3]);
        $this->assertSame("'@KategoriBerbahaya", $rows[1][2]);
    }

    public function test_export_avoids_n_plus_one_queries_across_many_transactions(): void
    {
        $user = User::factory()->create();
        $wallets = Wallet::factory()->count(5)->for($user)->create();
        $categories = Category::factory()->count(5)->for($user)->expense()->create();

        for ($i = 0; $i < 30; $i++) {
            Transaction::factory()->for($user)->expense()->create([
                'wallet_id' => $wallets[$i % 5]->id,
                'category_id' => $categories[$i % 5]->id,
                'amount' => 10000 + $i,
                'transaction_date' => '2026-12-24',
                'note' => "Transaksi {$i}",
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($user)->get(route('transactions.export'));
        $response->assertOk();
        $content = $response->streamedContent();

        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $rows = $this->parseCsvRows($content);
        $this->assertCount(31, $rows);
        $this->assertLessThanOrEqual(6, $queryCount);
    }

    public function test_transactions_index_displays_export_csv_button_forwarding_active_filters(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::factory()->for($user)->create(['name' => 'BCA']);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Kopi']);

        $filters = [
            'search' => 'kopi',
            'type' => TransactionType::Expense->value,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'date_preset' => 'custom',
            'date_from' => '2026-12-01',
            'date_to' => '2026-12-24',
        ];

        $response = $this->actingAs($user)->get(route('transactions.index', $filters));

        $response->assertOk();
        $response->assertSee('Ekspor CSV');
        $response->assertSee(route('transactions.export', $filters));
    }

    public function test_export_handles_nullable_category_and_date_presets_gracefully(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['name' => 'Tunai']);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Sementara']);

        $txToday = Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 15000,
            'transaction_date' => now()->toDateString(),
            'note' => 'Hari ini',
        ]);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 25000,
            'transaction_date' => now()->subMonths(2)->toDateString(),
            'note' => 'Dua bulan lalu',
        ]);

        // Delete category so category_id becomes null via nullOnDelete FK
        $category->delete();
        $this->assertNull($txToday->fresh()->category_id);

        $rows = $this->parseCsvRows(
            $this->actingAs($user)
                ->get(route('transactions.export', ['date_preset' => 'today']))
                ->assertOk()
                ->streamedContent()
        );

        $this->assertCount(2, $rows);
        $this->assertSame('Tanpa Kategori', $rows[1][2]);
        $this->assertSame('Hari ini', $rows[1][7]);
    }

    /**
     * Parse raw UTF-8 BOM CSV output into a list of row arrays.
     *
     * @return list<list<string>>
     */
    private function parseCsvRows(string $rawContent): array
    {
        $withoutBom = str_starts_with($rawContent, "\xEF\xBB\xBF")
            ? substr($rawContent, 3)
            : $rawContent;

        $handle = fopen('php://temp', 'r+');
        $this->assertNotFalse($handle);

        fwrite($handle, $withoutBom);
        rewind($handle);

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = array_map(static fn ($cell): string => (string) ($cell ?? ''), $row);
        }

        fclose($handle);

        return $rows;
    }
}
