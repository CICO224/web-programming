<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run with:  php artisan migrate:fresh --seed
     *
     * Demo logins (password for all: "password"):
     *   admin@mealmate.test  - admin
     *   user@mealmate.test   - normal user with a meal plan
     *
     * Change these passwords on the hosted site.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'MealMate Admin',
            'email' => 'admin@mealmate.test',
        ]);

        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'user@mealmate.test',
            'bio' => 'Home cook who loves Indonesian food and quick weeknight dinners.',
        ]);

        foreach (['Sari Wulandari', 'Budi Santoso', 'Maya Putri', 'Kevin Tan', 'Rina Hartono'] as $name) {
            User::factory()->create(['name' => $name]);
        }

        $this->call([
            CategorySeeder::class,
            RecipeSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }
}
