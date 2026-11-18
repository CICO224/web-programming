<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRateLimitersTest extends TestCase
{
    use RefreshDatabase;

    private function forgotPassword(string $email, string $ip = '203.0.113.5')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('password.email'), ['email' => $email]);
    }

    private function resetPassword(string $ip)
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('password.store'), ['token' => 'x', 'email' => 'nobody@example.com', 'password' => 'a-new-password-1', 'password_confirmation' => 'a-new-password-1']);
    }

    private function register(string $ip, int $n)
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('register'), [
                'name' => 'Tester',
                'email' => "tester{$n}@example.com",
                'password' => 'a-new-password-1',
                'password_confirmation' => 'a-new-password-1',
            ]);
    }

    public function test_requesting_password_resets_does_not_block_registration_from_the_same_ip(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->forgotPassword("nobody{$i}@example.com")->assertStatus(302);
        }
        $this->forgotPassword('nobody6@example.com')->assertStatus(429);

        // Same IP, different limiter bucket.
        $this->register('203.0.113.5', 1)->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'tester1@example.com']);
    }

    public function test_registration_and_password_reset_have_separate_buckets(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->register('203.0.113.9', $i);
        }
        $this->register('203.0.113.9', 6)->assertStatus(429);

        $this->resetPassword('203.0.113.9')->assertStatus(302);
    }

    public function test_password_email_is_limited_per_target_address_across_ips(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->forgotPassword('victim@example.com', "198.51.100.{$i}")->assertStatus(302);
        }

        // A sixth IP, never seen before, still hits the per-email cap (case-insensitive).
        $this->forgotPassword('Victim@Example.com', '198.51.100.99')->assertStatus(429)->assertHeader('Retry-After');

        // Other addresses from that same fresh IP are fine.
        $this->forgotPassword('someone-else@example.com', '198.51.100.99')->assertStatus(302);
    }

    public function test_ipv6_clients_share_one_bucket_per_slash_64(): void
    {
        $sameSubnet = [
            '2001:db8:1:2::1',
            '2001:db8:1:2::2',
            '2001:db8:1:2:aaaa:bbbb:cccc:dddd',
            '2001:db8:1:2:ffff:ffff:ffff:ffff',
            '2001:db8:1:2:1::1',
        ];

        foreach ($sameSubnet as $ip) {
            $this->resetPassword($ip)->assertStatus(302);
        }

        // Yet another address in the same /64: over the limit.
        $this->resetPassword('2001:db8:1:2:9::9')->assertStatus(429);

        // A different /64 has its own bucket.
        $this->resetPassword('2001:db8:1:3::1')->assertStatus(302);
    }

    public function test_ipv4_clients_keep_their_own_buckets(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->resetPassword('192.0.2.10')->assertStatus(302);
        }
        $this->resetPassword('192.0.2.10')->assertStatus(429);

        $this->resetPassword('192.0.2.11')->assertStatus(302);
    }

    public function test_an_ipv4_mapped_ipv6_address_is_keyed_as_ipv4(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->resetPassword('192.0.2.20')->assertStatus(302);
        }

        $this->resetPassword('::ffff:192.0.2.20')->assertStatus(429);
    }
}
