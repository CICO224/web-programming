<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/*
 * php artisan mealmate:check-db
 *
 * Shows which database the app will use (never the password) and tries to
 * connect. Runs on start-up on the hosted site so setup mistakes are obvious.
 */
Artisan::command('mealmate:check-db', function () {
    $name = config('database.default');
    // Read DB_URL the same way Laravel does, so the host shown is the real one.
    $config = (new ConfigurationUrlParser)->parseConfiguration(config("database.connections.{$name}"));

    $this->line(sprintf(
        'Database: %s on %s:%s as "%s"',
        $config['database'] ?? '?', $config['host'] ?? '?', $config['port'] ?? '?', $config['username'] ?? '?'
    ));

    try {
        DB::connection()->getPdo();
        $this->info('Database connection OK.');

        return 0;
    } catch (Throwable $e) {
        $this->error('Cannot connect: '.$e->getMessage());

        if (in_array($config['host'] ?? '', ['127.0.0.1', 'localhost'], true)) {
            $this->warn('The host is this server itself, so DB_URL (or DB_HOST) is missing.');
            $this->warn('On Railway set DB_URL=${{MySQL.MYSQL_URL}} and remove DB_HOST / DB_DATABASE copied from your local .env.');
        }

        return 1;
    }
})->purpose('Check the database settings and connection');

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

    if ($this->getLaravel()->isProduction()) {
        $demoPassword = config('app.demo_password');

        if (blank($demoPassword) || strlen($demoPassword) < 12) {
            $this->error('DEMO_PASSWORD must be set to a private value of at least 12 characters before seeding demo data in production.');

            return 1;
        }
    }

    $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
    $this->info('Demo data added. Log in as admin@mealmate.test with the DEMO_PASSWORD you set.');
})->purpose('Add the demo data to an empty database');
