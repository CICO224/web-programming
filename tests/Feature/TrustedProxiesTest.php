<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TrustedProxiesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/_test/client', fn (Request $request) => response()->json([
            'ip' => $request->ip(),
            'secure' => $request->isSecure(),
        ]));
    }

    /** Parse a TRUSTED_PROXIES value the same way config/trustedproxy.php does. */
    private function parse(?string $value): string|array
    {
        $repository = Env::getRepository();
        $previous = $repository->get('TRUSTED_PROXIES');

        try {
            $value === null ? $repository->clear('TRUSTED_PROXIES') : $repository->set('TRUSTED_PROXIES', $value);

            return (require config_path('trustedproxy.php'))['proxies'];
        } finally {
            $previous === null ? $repository->clear('TRUSTED_PROXIES') : $repository->set('TRUSTED_PROXIES', $previous);
        }
    }

    /** @return array{ip: string, secure: bool} */
    private function clientSeenBy(string|array $proxies, string $remoteAddr, string $forwardedFor): array
    {
        config(['trustedproxy.proxies' => $proxies]);

        return $this->withServerVariables(['REMOTE_ADDR' => $remoteAddr])
            ->withHeaders(['X-Forwarded-For' => $forwardedFor, 'X-Forwarded-Proto' => 'https'])
            ->getJson('/_test/client')
            ->assertOk()
            ->json();
    }

    public function test_wildcard_stays_the_string_asterisk(): void
    {
        $this->assertSame('*', $this->parse('*'));
        $this->assertSame('*', $this->parse(' * '));
    }

    public function test_a_cidr_list_becomes_an_array(): void
    {
        $this->assertSame(['10.0.0.0/8', '192.168.0.0/16', '172.16.0.5'], $this->parse('10.0.0.0/8, 192.168.0.0/16,,172.16.0.5'));
    }

    public function test_unset_or_empty_trusts_nothing(): void
    {
        $this->assertSame([], $this->parse(null));
        $this->assertSame([], $this->parse(''));
    }

    public function test_wildcard_takes_the_client_ip_from_the_forwarded_header(): void
    {
        $client = $this->clientSeenBy('*', '10.1.1.1', '203.0.113.77');

        $this->assertSame('203.0.113.77', $client['ip']);
        $this->assertTrue($client['secure']);
    }

    public function test_wildcard_ignores_a_forged_leftmost_forwarded_entry(): void
    {
        // The edge appends the real peer on the right; 1.2.3.4 is the forged part.
        $client = $this->clientSeenBy('*', '10.1.1.1', '1.2.3.4, 203.0.113.77');

        $this->assertSame('203.0.113.77', $client['ip']);
    }

    public function test_a_cidr_list_trusts_a_proxy_inside_the_ranges(): void
    {
        $client = $this->clientSeenBy(['10.0.0.0/8', '192.168.0.0/16'], '10.1.1.1', '203.0.113.77');

        $this->assertSame('203.0.113.77', $client['ip']);
        $this->assertTrue($client['secure']);
    }

    public function test_a_cidr_list_ignores_a_proxy_outside_the_ranges(): void
    {
        $client = $this->clientSeenBy(['10.0.0.0/8', '192.168.0.0/16'], '172.16.0.5', '203.0.113.77');

        $this->assertSame('172.16.0.5', $client['ip']);
        $this->assertFalse($client['secure']);
    }

    public function test_unset_ignores_forwarded_headers(): void
    {
        $client = $this->clientSeenBy($this->parse(null), '10.1.1.1', '203.0.113.77');

        $this->assertSame('10.1.1.1', $client['ip']);
        $this->assertFalse($client['secure']);
    }

    public function test_x_forwarded_for_is_ignored_when_no_proxy_is_trusted(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            $this->withHeaders(['X-Forwarded-For' => "10.0.0.{$i}"])
                ->get(route('what-can-i-cook'))
                ->assertOk();
        }

        $this->withHeaders(['X-Forwarded-For' => '10.0.0.99'])
            ->get(route('what-can-i-cook'))
            ->assertStatus(429);
    }

    public function test_with_wildcard_each_client_gets_its_own_rate_limit_bucket(): void
    {
        config(['trustedproxy.proxies' => '*']);

        for ($i = 1; $i <= 30; $i++) {
            $this->withHeaders(['X-Forwarded-For' => '203.0.113.10'])
                ->get(route('what-can-i-cook'))
                ->assertOk();
        }

        $this->withHeaders(['X-Forwarded-For' => '203.0.113.10'])->get(route('what-can-i-cook'))->assertStatus(429);
        $this->withHeaders(['X-Forwarded-For' => '203.0.113.11'])->get(route('what-can-i-cook'))->assertOk();
    }
}
