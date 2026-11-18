<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_404_page_is_friendly_and_its_inline_code_carries_the_csp_nonce(): void
    {
        $response = $this->get('/this-page-does-not-exist')->assertNotFound();

        $response->assertSee("We couldn't find that page")
            ->assertSee('Go to the home page')
            ->assertSee("localStorage.getItem('mealmate-theme')", false);

        preg_match("/'nonce-([^']+)'/", (string) $response->headers->get('Content-Security-Policy'), $csp);
        $response->assertSee('<script nonce="'.$csp[1].'">', false)
            ->assertSee('<style nonce="'.$csp[1].'">', false)
            ->assertDontSee('javascript:', false);
    }
}
