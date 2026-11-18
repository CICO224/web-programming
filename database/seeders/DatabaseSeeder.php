<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run with:  php artisan migrate:fresh --seed
     *
     * Demo logins (password: DEMO_PASSWORD from .env; locally "password" if not set,
     * but in production it must be set to a strong private value or this throws):
     *   admin@mealmate.test  - admin
     *   user@mealmate.test   - normal user with a meal plan
     *   sari@, budi@, maya@, kevin@, rina@mealmate.test - other cooks
     */
    public function run(): void
    {
        // The single choke point: db:seed, migrate:fresh --seed and mealmate:seed-demo
        // all end up here, so the production check lives here and nowhere else.
        if (app()->isProduction() && ($problem = static::demoPasswordProblem(config('app.demo_password')))) {
            throw new RuntimeException($problem);
        }

        $password = Hash::make(config('app.demo_password'));

        User::factory()->admin()->create([
            'name' => 'MealMate Admin',
            'email' => 'admin@mealmate.test',
            'password' => $password,
        ]);

        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'user@mealmate.test',
            'password' => $password,
            'bio' => 'Home cook who loves Indonesian food and quick weeknight dinners.',
        ]);

        $cooks = [
            'Sari Wulandari' => 'Grew up cooking with my grandmother in Yogyakarta.',
            'Budi Santoso' => 'Weekend cook, weekday noodle fan.',
            'Maya Putri' => 'Baking is my therapy.',
            'Kevin Tan' => 'Trying a new recipe every week.',
            'Rina Hartono' => 'Healthy food that still tastes good.',
        ];
        foreach ($cooks as $name => $bio) {
            User::factory()->create([
                'name' => $name,
                'email' => strtolower(strtok($name, ' ')).'@mealmate.test',
                'password' => $password,
                'bio' => $bio,
            ]);
        }

        $this->call([
            CategorySeeder::class,
            RecipeSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }

    /** Words that make a demo password trivially guessable, even when repeated or padded with digits. */
    private const WEAK_WORDS = ['password', 'passw0rd', 'changeme', 'letmein', 'qwerty', 'admin', 'welcome', 'mealmate', 'demo'];

    /**
     * Why a demo password is not acceptable in production, or null if it is fine.
     */
    public static function demoPasswordProblem(?string $password): ?string
    {
        if (blank($password)) {
            return 'DEMO_PASSWORD must be set to a private value of at least 12 characters before seeding demo data in production.';
        }

        if (strlen($password) < 12) {
            return 'DEMO_PASSWORD is too short: use a private value of at least 12 characters before seeding demo data in production.';
        }

        // Strip the common words and digits: nothing left means it was only "passwordpassword", "changeme2024" etc.
        $leftover = preg_replace('/[^a-z]/', '', str_replace(self::WEAK_WORDS, '', preg_replace('/[^a-z0-9]/', '', strtolower($password))));

        if ($leftover === '') {
            return 'DEMO_PASSWORD is too easy to guess (it is only common words or digits): use a private value before seeding demo data in production.';
        }

        return null;
    }
}
