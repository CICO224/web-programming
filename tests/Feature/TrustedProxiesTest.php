<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustedProxiesTest extends TestCase
{
    use RefreshDatabase;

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
}
