<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run with:  php artisan migrate:fresh --seed
     *
     * Demo logins (password: DEMO_PASSWORD from .env, "password" if not set):
     *   admin@mealmate.test  - admin
     *   user@mealmate.test   - normal user with a meal plan
     *   sari@, budi@, maya@, kevin@, rina@mealmate.test - other cooks
     */
    public function run(): void
    {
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
}
