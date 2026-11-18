<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\Concerns\FakesEnvironment;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use FakesEnvironment;
    use RefreshDatabase;

    /** @return array<string, array{0: ?string}> */
    public static function unacceptableProductionPasswords(): array
    {
        return [
            'null' => [null],
            'blank' => [''],
            'whitespace' => ['   '],
            'the old default' => ['password'],
            'too short' => ['Sh0rt-pass!'],
            'repeated common word' => ['passwordpassword'],
            'word plus digits' => ['changeme20241234'],
            'mixed case words' => ['Admin-Password-123'],
        ];
    }

    #[DataProvider('unacceptableProductionPasswords')]
    public function test_database_seeder_refuses_a_bad_demo_password_in_production(?string $password): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => $password]);

        try {
            app(DatabaseSeeder::class)->run();
            $this->fail('DatabaseSeeder should have refused to seed.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('DEMO_PASSWORD', $e->getMessage());
        }

        $this->assertSame(0, User::count());
    }

    public function test_db_seed_force_cannot_bypass_the_guard_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'password']);

        try {
            Artisan::call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
            $this->fail('db:seed should have refused to seed.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('DEMO_PASSWORD', $e->getMessage());
        }

        $this->assertSame(0, User::count());
    }

    public function test_database_seeder_accepts_a_strong_private_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'a-strong-private-passphrase']);

        app(DatabaseSeeder::class)->run();

        $this->assertNotNull(User::where('email', 'admin@mealmate.test')->first());
    }

    public function test_database_seeder_still_works_with_the_throwaway_password_outside_production(): void
    {
        config(['app.demo_password' => 'password']);

        app(DatabaseSeeder::class)->run();

        $this->assertNotNull(User::where('email', 'admin@mealmate.test')->first());
    }

    public function test_config_has_no_password_default_in_production(): void
    {
        $this->assertNull($this->demoPasswordConfigFor(env: 'production', demoPassword: null));
        $this->assertNull($this->demoPasswordConfigFor(env: 'production', demoPassword: ''));
        $this->assertSame('a-private-value', $this->demoPasswordConfigFor(env: 'production', demoPassword: 'a-private-value'));
    }

    public function test_config_falls_back_to_the_throwaway_password_outside_production(): void
    {
        $this->assertSame('password', $this->demoPasswordConfigFor(env: 'local', demoPassword: null));
        $this->assertSame('password', $this->demoPasswordConfigFor(env: 'local', demoPassword: ''));
    }

    /** Evaluate config/app.php as if APP_ENV and DEMO_PASSWORD had these values. */
    private function demoPasswordConfigFor(string $env, ?string $demoPassword): ?string
    {
        return $this->configFileWithEnv('app', ['APP_ENV' => $env, 'DEMO_PASSWORD' => $demoPassword])['demo_password'];
    }
}
