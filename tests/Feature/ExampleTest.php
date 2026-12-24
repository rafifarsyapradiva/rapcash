<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('RapCash');
        $response->assertSee('data-rapcash-hero-3d', false);
        $response->assertSee('data-hero-fallback', false);
        $response->assertSee('Mulai Gratis');
    }

    public function test_landing_page_shows_dashboard_link_when_authenticated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Buka Dashboard');
    }
}
