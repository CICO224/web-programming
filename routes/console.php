<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;

/*
 * php artisan mealmate:seed-demo
 *
 * Fills the database with the demo users, recipes and meal plan, but only
 * if it has no users yet. Safe to run on every deploy: it never wipes data.
 */
Artisan::command('mealmate:seed-demo', function () {
    if (User::query()->exists()) {
        $this->info('The database already has users, so the demo data was not added again.');

        return;
    }

    $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
    $this->info('Demo data added. Log in as admin@mealmate.test with the DEMO_PASSWORD you set.');
})->purpose('Add the demo data to an empty database');
