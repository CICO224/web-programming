<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_theme_switch_is_in_the_top_bar_for_guests_and_users(): void
    {
        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('role="radiogroup"', false)
            ->assertSee('aria-label="Color theme"', false)
            ->assertSee("\$store.theme.set('light')", false)
            ->assertSee("\$store.theme.set('dark')", false)
            ->assertSee("\$store.theme.set('system')", false);

        $this->actingAs(User::factory()->create())->get(route('recipes.index'))
            ->assertSee('aria-label="Color theme"', false);
    }

    public function test_the_theme_switch_is_on_the_guest_auth_pages(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('aria-label="Color theme"', false);
    }

    public function test_the_pre_paint_theme_script_carries_the_csp_nonce(): void
    {
        $response = $this->get(route('login'));

        preg_match("/'nonce-([^']+)'/", (string) $response->headers->get('Content-Security-Policy'), $csp);
        $this->assertNotEmpty($csp[1] ?? null);

        // The inline script must carry the same nonce, or the CSP blocks it and the page flashes.
        $response->assertSee('<script nonce="'.$csp[1].'">', false);
        $response->assertSee("localStorage.getItem('mealmate-theme')", false);
    }
}
