<?php

namespace Tests\Feature;

use App\Models\User;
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
}
