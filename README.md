<img src="public/favicon.svg" width="64" height="64" alt="">

# MealMate

**Recipe sharing and weekly meal planning.** Users share recipes, rate and save them, put them on a
weekly meal plan, and get one shopping list with every ingredient added up.

Final project for **COMP6821001 – Web Programming**, built with **Laravel 11**, **MySQL**, Blade,
Tailwind CSS and Alpine.js.

## Features

| Area | What it does |
|---|---|
| Accounts | Register, log in, password reset, profile photo and bio, public cook profiles |
| Recipes | Create, edit and delete with photo, ingredients (amount + unit) and steps; only the owner or an admin can change one |
| Browse | Search by name **or ingredient**, filter by category, difficulty and time, sort by newest / top rated / most saved / quickest |
| Reviews & favorites | 1–5 star reviews (one per user, not on your own recipe), ♡ save without reloading |
| Servings scaler | Change servings on a recipe page and every amount updates |
| Meal planner | 7 days × breakfast / lunch / dinner / snack, recipe picker, copy last week, clear week |
| Shopping list | Adds up the week's ingredients (200 g + 0.3 kg chicken = 500 g), scaled to planned servings; tick off items, print, or download a PDF |
| What can I cook? | Enter what's in your fridge and get recipes ranked by how much you already have |
| Admin panel | Dashboard with charts, manage users and roles, recipes, categories, ingredient rename/merge, review moderation |

## Database

```mermaid
erDiagram
    users ||--o{ recipes : posts
    users ||--o{ reviews : writes
    users ||--o{ meal_plans : plans
    users }o--o{ recipes : "favorites"
    users ||--o{ shopping_list_checks : ticks
    categories ||--o{ recipes : groups
    recipes ||--o{ recipe_steps : has
    recipes }o--o{ ingredients : "ingredient_recipe (quantity, unit, note)"
    recipes ||--o{ reviews : receives
    recipes ||--o{ meal_plans : "planned in"
```

The shared `ingredients` table is what makes the shopping list work: every recipe that uses
"Garlic" points at the same row, so amounts can be added together. Units come from a fixed list
(`app/Enums/Unit.php`) so kg and g, or l and ml, can be combined.

## Where things are

| Look in | For |
|---|---|
| `routes/web.php` | Every page and who can open it |
| `app/Http/Controllers/` | What each page does (`Admin/` for the admin panel) |
| `app/Models/` | Tables and their relationships |
| `app/Policies/` | Who may edit or delete what |
| `app/Services/ShoppingListBuilder.php` | Shopping list maths (scale, convert, add up) |
| `app/Services/RecipeMatcher.php` | "What can I cook?" ranking |
| `app/Actions/SaveRecipe.php` | Saving a recipe with its photo, ingredients and steps |
| `resources/views/` | Blade pages; `components/` for reusable parts |
| `resources/js/app.js` | Alpine.js parts: form rows, heart button, planner picker, scaler |
| `database/seeders/data/recipes.php` | The 14 demo recipes |
| `tests/Feature/` | Automated tests (`php artisan test`) |

## Run it on your computer

You need PHP 8.4 or newer, Composer, Node.js and MySQL (for example Laravel Herd + XAMPP).

```bash
composer install
cp .env.example .env          # on Windows: copy .env.example .env
php artisan key:generate
php artisan storage:link
npm install
npm run build                 # or keep "npm run dev" running while you edit
```

Create an empty MySQL database called `mealmate`, then:

```bash
php artisan migrate:fresh --seed
```

Open the site (with Herd: `http://<folder-name>.test`, or run `php artisan serve` and open
`http://127.0.0.1:8000`).

**Demo logins** (password `password`, or whatever `DEMO_PASSWORD` is set to):

| Email | Role |
|---|---|
| `admin@mealmate.test` | Admin |
| `user@mealmate.test` | User with a full meal plan this week |
| `sari@`, `budi@`, `maya@`, `kevin@`, `rina@mealmate.test` | Other cooks |

## Tests

```bash
php artisan test
```

Tests use a temporary in-memory SQLite database, so they never touch your MySQL data.

## Putting it online

See [DEPLOYMENT.md](DEPLOYMENT.md) (Railway with the included `Dockerfile`).

## Note on Laravel 11

The course limits the project to Laravel 11, which no longer receives security fixes. Composer
blocks it by default, so `composer.json` ignores the advisories for `laravel/framework`. The
known issues are handled or don't apply: `APP_DEBUG=false` on the hosted site, email fields reject
line breaks, and the app doesn't use signed URLs or the Concurrency feature.
