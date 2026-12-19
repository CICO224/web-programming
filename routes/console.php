<?php

use App\Enums\Role;
use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RecipeSeeder;
use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

    // Friendly early exit; DatabaseSeeder::run() enforces the same rule for every other
    // way of seeding (db:seed, migrate:fresh --seed).
    if ($this->getLaravel()->isProduction() && ($problem = DatabaseSeeder::demoPasswordProblem(config('app.demo_password')))) {
        $this->error($problem);

        return 1;
    }

    $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
    $this->info('Demo data added. Log in as admin@mealmate.test with the DEMO_PASSWORD you set.');
})->purpose('Add the demo data to an empty database');

/*
 * php artisan mealmate:sync-admin
 *
 * Makes sure admin@mealmate.test exists, is an admin and uses the current
 * DEMO_PASSWORD. Runs on every start-up on the hosted site, so changing
 * DEMO_PASSWORD in Railway and redeploying always fixes the admin login.
 */
Artisan::command('mealmate:sync-admin', function () {
    $password = config('app.demo_password');

    if ($this->getLaravel()->isProduction() && ($problem = DatabaseSeeder::demoPasswordProblem($password))) {
        $this->error($problem.' The admin account was not updated.');

        return 1;
    }

    $admin = User::query()->firstOrNew(['email' => 'admin@mealmate.test']);
    $admin->forceFill([
        'name' => $admin->name ?: 'MealMate Admin',
        'role' => Role::Admin,
        // Keep the hash if the password is unchanged: a new hash would log the admin out on every deploy.
        'password' => $admin->password && Hash::check($password, $admin->password) ? $admin->password : Hash::make($password),
        'email_verified_at' => $admin->email_verified_at ?? now(),
    ])->save();

    $this->info('Admin ready: log in as admin@mealmate.test with your DEMO_PASSWORD.');
})->purpose('Create or update the admin account from DEMO_PASSWORD');

/*
 * php artisan mealmate:attach-demo-photos
 *
 * Copies bundled demo recipe photos into public storage and attaches them to
 * any matching demo recipes that do not already have a photo. Never overwrites
 * an existing image.
 */
Artisan::command('mealmate:attach-demo-photos', function () {
    $recipes = require database_path('seeders/data/recipes.php');
    $attached = 0;

    foreach ($recipes as $data) {
        $file = $data['image'] ?? null;

        if (! $file) {
            continue;
        }

        $slug = Str::slug($data['title']);

        $matches = Recipe::query()
            ->where(function ($query) use ($data, $slug) {
                $query->where('title', $data['title'])
                    ->orWhere('slug', $slug);
            })
            ->where(function ($query) {
                $query->whereNull('image')->orWhere('image', '');
            })
            ->get();

        foreach ($matches as $recipe) {
            $path = RecipeSeeder::copyImage($file);

            if (! $path) {
                continue;
            }

            $recipe->forceFill(['image' => $path])->save();
            $attached++;
        }
    }

    $this->info("Attached demo photos to {$attached} ".Str::plural('recipe', $attached).'.');
})->purpose('Attach bundled demo photos to demo recipes that do not have one');
