<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_every_web_response(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeaderMissing('X-Powered-By');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[^']+' 'unsafe-eval'/", $csp);
    }

    public function test_the_csp_nonce_changes_between_requests(): void
    {
        $first = $this->extractNonce($this->get('/'));
        $second = $this->extractNonce($this->get('/'));

        $this->assertNotSame($first, $second);
    }

    public function test_hsts_is_only_sent_in_production(): void
    {
        $this->get('/')->assertHeaderMissing('Strict-Transport-Security');

        $this->app['env'] = 'production';

        $this->get('/')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    private function assertHasSecurityHeaders($response): void
    {
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("frame-ancestors 'none'", (string) $response->headers->get('Content-Security-Policy'));
        $response->assertHeaderMissing('X-Powered-By');
    }

    public function test_security_headers_are_present_on_a_404(): void
    {
        $response = $this->get('/this-page-does-not-exist');

        $response->assertNotFound();
        $this->assertHasSecurityHeaders($response);
    }

    public function test_security_headers_are_present_on_the_health_check(): void
    {
        $response = $this->get('/up');

        $response->assertOk();
        $this->assertHasSecurityHeaders($response);
    }

    public function test_security_headers_are_present_on_a_guest_redirect_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
        $this->assertHasSecurityHeaders($response);
    }

    public function test_security_headers_are_present_on_a_429(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->get(route('ingredients.suggest', ['q' => 'ga']))->assertOk();
        }

        $response = $this->get(route('ingredients.suggest', ['q' => 'ga']));

        $response->assertStatus(429);
        $response->assertHeader('Retry-After');
        $this->assertHasSecurityHeaders($response);
    }

    public function test_hsts_is_also_sent_on_redirects_and_404s_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/admin')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $this->get('/this-page-does-not-exist')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_script_src_does_not_allow_unsafe_inline(): void
    {
        preg_match('/script-src[^;]*/', (string) $this->get('/')->headers->get('Content-Security-Policy'), $matches);

        $this->assertStringNotContainsString("'unsafe-inline'", $matches[0]);
    }

    public function test_csp_does_not_allow_the_unused_bunny_fonts_host(): void
    {
        $csp = (string) $this->get('/')->headers->get('Content-Security-Policy');

        $this->assertStringNotContainsString('fonts.bunny.net', $csp);
        $this->assertStringContainsString("style-src 'self' 'unsafe-inline';", $csp);
        $this->assertStringContainsString("font-src 'self';", $csp);
    }

    public function test_upgrade_insecure_requests_is_only_sent_in_production(): void
    {
        $this->assertStringNotContainsString('upgrade-insecure-requests', (string) $this->get('/')->headers->get('Content-Security-Policy'));

        $this->app['env'] = 'production';

        $this->assertStringContainsString('upgrade-insecure-requests', (string) $this->get('/')->headers->get('Content-Security-Policy'));
    }

    private function extractNonce($response): string
    {
        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $matches);

        return $matches[1];
    }
}
