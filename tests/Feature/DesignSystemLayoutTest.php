<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignSystemLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_responsive_app_shell_fonts_fab_and_toast_container(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Plus+Jakarta+Sans', false);
        $response->assertSee('JetBrains+Mono', false);
        $response->assertSee('app-canvas', false);
        $response->assertSee('aria-label="Navigasi sidebar"', false);
        $response->assertSee('aria-label="Navigasi bawah"', false);
        $response->assertSee('glass-dock', false);
        $response->assertSee('data-rapcash-fab', false);
        $response->assertSee('quick-add-transaction', false);
        $response->assertSee('Catat Transaksi Cepat');
        $response->assertSee('data-rapcash-toast-container', false);
        $response->assertSee('meta name="theme-color"', false);
        $response->assertSee('rapcash-theme', false);
        $response->assertSee(':aria-pressed="$store.theme.dark.toString()"', false);
    }

    public function test_shells_and_views_enforce_dynamic_viewport_three_tier_navigation_and_no_horizontal_overflow_hacks(): void
    {
        $user = User::factory()->create();

        $publicUrls = [
            url('/'),
            route('login'),
            route('register'),
        ];

        foreach ($publicUrls as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('min-h-dvh', false);
            $response->assertSee('overflow-x-clip', false);
            $response->assertDontSee('min-h-screen', false);
            $response->assertDontSee('overflow-x-hidden', false);
        }

        $authUrls = [
            route('dashboard'),
            route('transactions.index'),
            route('wallets.index'),
            route('categories.index'),
            route('budgets.index'),
            route('profile.edit'),
        ];

        foreach ($authUrls as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $response->assertSee('min-h-dvh', false);
            $response->assertSee('overflow-x-clip', false);
            $response->assertSee('md:w-20', false);
            $response->assertSee('lg:w-72', false);
            $response->assertSee('md:pl-20 lg:pl-72', false);
            $response->assertSee('pb-28 md:pb-12', false);
            $response->assertSee('env(safe-area-inset-bottom)', false);
            $response->assertSee('rounded-t-3xl', false);
            $response->assertSee('max-h-[90dvh]', false);
            $response->assertDontSee('min-h-screen', false);
            $response->assertDontSee('overflow-x-hidden', false);
        }
    }

    public function test_operational_lists_render_mobile_stacked_rows_and_desktop_tables_when_populated(): void
    {
        $user = User::factory()->create(['currency' => 'IDR']);
        $wallet = Wallet::factory()->for($user)->create(['name' => 'Tunai', 'balance' => 500000]);
        $category = Category::factory()->for($user)->expense()->create(['name' => 'Makan']);

        Transaction::factory()->for($user)->expense()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 45000,
            'transaction_date' => now()->toDateString(),
            'note' => 'Makan Siang',
        ]);

        foreach ([route('dashboard'), route('transactions.index')] as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $response->assertSee('md:hidden', false);
            $response->assertSee('hidden overflow-x-auto md:block', false);
            $response->assertSee('<table class="w-full border-collapse text-left">', false);
            $response->assertSee('tabular-nums-money', false);
        }
    }

    public function test_budgets_page_uses_app_shell_and_marks_budget_navigation_active(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('budgets.index'));

        $response->assertOk();
        $response->assertSee('Anggaran Bulanan');
        $response->assertSee('aria-current="page"', false);
    }

    public function test_profile_page_uses_app_shell_and_marks_profile_navigation_active(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertSee('aria-label="Navigasi sidebar"', false);
        $response->assertSee('aria-label="Navigasi bawah"', false);
        $response->assertSee('aria-current="page"', false);
        $response->assertSee('data-rapcash-fab', false);
        $response->assertSee('data-rapcash-toast-container', false);
    }

    public function test_session_flash_messages_hydrate_global_toast_container(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession([
                'success' => 'Dompet berhasil disimpan.',
                'warning' => 'Anggaran mendekati batas.',
                'error' => 'Gagal memproses data.',
                'status' => 'profile-updated',
            ])
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dompet berhasil disimpan.', false);
        $response->assertSee('Anggaran mendekati batas.', false);
        $response->assertSee('Gagal memproses data.', false);
        $response->assertSee('Profil berhasil diperbarui.', false);
    }

    public function test_public_and_app_views_lock_material_you_fonts_without_generic_ai_fonts(): void
    {
        $user = User::factory()->create();

        $guestRoutes = [
            url('/'),
            route('login'),
            route('register'),
        ];

        foreach ($guestRoutes as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('Plus+Jakarta+Sans', false);
            $response->assertSee('JetBrains+Mono', false);
            $this->assertNoForbiddenFonts($response->getContent());
        }

        $authRoutes = [
            route('dashboard'),
            route('transactions.index'),
            route('wallets.index'),
            route('categories.index'),
            route('budgets.index'),
            route('profile.edit'),
        ];

        foreach ($authRoutes as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $response->assertSee('Plus+Jakarta+Sans', false);
            $response->assertSee('JetBrains+Mono', false);
            $this->assertNoForbiddenFonts($response->getContent());
        }
    }

    private function assertNoForbiddenFonts(string $html): void
    {
        $forbiddenFonts = [
            'Inter',
            'Roboto',
            'Arial',
            'Open Sans',
            'Poppins',
            'Space Grotesk',
            'Figtree',
        ];

        foreach ($forbiddenFonts as $font) {
            $this->assertDoesNotMatchRegularExpression(
                '/font-family[^;]*\b'.preg_quote($font, '/').'\b/i',
                $html
            );
            $this->assertDoesNotMatchRegularExpression(
                '/fonts\.googleapis\.com[^"\']*family=[^"\']*\b'.preg_quote(str_replace(' ', '+', $font), '/').'\b/i',
                $html
            );
        }
    }
}
