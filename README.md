<div align="center">

<img src="public/favicon.svg" width="72" height="72" alt="MealMate logo">

# MealMate

**Find a recipe. Plan your week. Your shopping list builds itself.**

[**Live app**](https://web-programming-production-f0b13bd2.up.railway.app) ·
[**Presentation slides**](https://docs.google.com/presentation/d/1fYS2CF5K8WLSf55KQC5ym65Wti8Ooin9urmmdQ4alNk/edit?usp=sharing) ·
[**Contributions**](#team-and-contributions) ·
[**Run it locally**](#run-it-on-your-computer)

Final project for **COMP6821001 – Web Programming**<br>
Laravel 12 · MySQL · Blade · Tailwind CSS · Alpine.js

</div>

![MealMate's weekly meal planner](docs/screenshots/planner.png)

## The problem

People who cook at home plan their meals in three separate places: recipes sit in browser tabs and
screenshots, the week's plan is in their head, and the grocery list is written by hand. If two
recipes need garlic, they add it up themselves or buy it twice, and food goes to waste.

| Who has this problem | How MealMate helps |
|---|---|
| **Students** living away from home, on a budget | One combined list, so nothing is bought twice |
| **Young workers** who are busy on weekdays | Plan once, then do one shopping trip for the week |
| **Families** cooking for more people | Scale any recipe to the number of people eating |

## The solution: Find → Plan → Shop

1. **Find** recipes by name, ingredient or category.
2. **Plan** lunch and dinner for each day of the week.
3. **Shop** with a list that adds up and scales every ingredient for you.

## Features

| Area | What it does |
|---|---|
| Accounts | Register, log in, log out, password reset, edit profile, optional GitHub login |
| Recipes | Create, edit and delete with photo, ingredients (amount + unit) and steps; only the owner or an admin can change one |
| Browse | Search by name **or ingredient**, filter by category, newest first |
| Reviews & favorites | 1–5 star reviews (one per user, not on your own recipe), ♡ save without reloading |
| Servings scaler | Change servings on a recipe page and every amount updates |
| Meal planner | 7 days × lunch / dinner (14 slots), recipe picker, clear week |
| Shopping list | Adds up the week's ingredients (200 g + 0.3 kg chicken = 500 g), scaled to planned servings; tick off items or reset |
| Admin panel | Dashboard with summary counts, manage users and roles, recipes, categories, review moderation |
| Languages | Switch between English and Bahasa Indonesia |

## Test accounts

| Email | Role |
|---|---|
| `admin@mealmate.test` | Admin |
| `user@mealmate.test` | Normal user with a meal plan |
| `sari@`, `budi@`, `maya@`, `kevin@`, `rina@mealmate.test` | Normal users who posted recipes |

- **On your computer:** the password is `password` (or your `DEMO_PASSWORD`).
- **On the live app:** this repository is public and the admin account uses the same password, so the
  password is given to the lecturer privately. Anyone can register a normal account.

## Team and contributions

<table>
  <thead>
    <tr>
      <th align="center" width="33%">Richson Limec</th>
      <th align="center" width="33%">Harizal Lim</th>
      <th align="center" width="33%">Gregorius Clayton Astawa</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td align="center"><code>2802453950</code></td>
      <td align="center"><code>2802430253</code></td>
      <td align="center"><code>2802400742</code></td>
    </tr>
    <tr>
      <td align="center"><h2>40%</h2>🟩🟩🟩🟩⬜⬜⬜⬜⬜⬜</td>
      <td align="center"><h2>30%</h2>🟦🟦🟦⬜⬜⬜⬜⬜⬜⬜</td>
      <td align="center"><h2>30%</h2>🟧🟧🟧⬜⬜⬜⬜⬜⬜⬜</td>
    </tr>
    <tr>
      <td align="center"><b>Development and deployment</b></td>
      <td align="center"><b>Content and research</b></td>
      <td align="center"><b>Testing and presentation</b></td>
    </tr>
    <tr>
      <td valign="top">
        <ul>
          <li>Laravel backend and database</li>
          <li>User interface</li>
          <li>Security and automated tests</li>
          <li>Railway deployment</li>
          <li>Presents the live demo</li>
        </ul>
      </td>
      <td valign="top">
        <ul>
          <li>Recipe data</li>
          <li>Recipe photos</li>
          <li>Problem background</li>
          <li>Presents the background and the idea</li>
        </ul>
      </td>
      <td valign="top">
        <ul>
          <li>Testing the app</li>
          <li>Slide design</li>
          <li>Target users</li>
          <li>Presents who the app is for</li>
        </ul>
      </td>
    </tr>
  </tbody>
</table>

## How it meets the project requirements

| Requirement | Where to find it |
|---|---|
| Register, login, logout | `routes/auth.php`, `app/Http/Controllers/Auth/` |
| Users do something in the app | Post recipes, write reviews, plan meals, tick off the shopping list |
| Pages protected with middleware | `auth` and `admin` groups in `routes/web.php`, `EnsureUserIsAdmin` |
| CRUD on the main data | `RecipeController`, with `RecipePolicy` deciding who may change a recipe |
| MVC structure | `routes/` → `app/Http/Controllers/` → `resources/views/` |
| Migrations and Eloquent models | `database/migrations/`, `app/Models/` (diagram below) |
| Form validation and `@csrf` | `app/Http/Requests/`, every `POST` form in `resources/views/` |
| Session / flash messages | `->with('success', …)` in controllers, shown by `components/toast.blade.php` |

**Bonus items**

| Bonus | Where to find it |
|---|---|
| Localization | `lang/id.json`, `lang/id/`, `SetLocale`, `LocaleController` |
| GitHub login | `GithubController` (Laravel Socialite); shown once its keys are set |
| Seeders | `database/seeders/` |
| File upload | Recipe photos: `RecipeRequest`, `SaveRecipe` |
| Search / filter | `RecipeController@index`, `Recipe::scopeSearch` |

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
| `app/Actions/SaveRecipe.php` | Saving a recipe with its photo, ingredients and steps |
| `lang/` | Indonesian translations |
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

Then log in with one of the [test accounts](#test-accounts).

**GitHub login (optional).** Create an OAuth app at <https://github.com/settings/developers> with the
callback URL `<APP_URL>/auth/github/callback`, then put its `GITHUB_CLIENT_ID` and
`GITHUB_CLIENT_SECRET` in `.env`. The button stays hidden until both are set.

## Tests

```bash
php artisan test
```

Tests use a temporary in-memory SQLite database, so they never touch your MySQL data.

## Putting it online

See [DEPLOYMENT.md](DEPLOYMENT.md) (Railway with the included `Dockerfile`).

## Security

- Only the owner or an admin can change a recipe; meal plans and shopping lists are private to their owner.
- `role` can't be set from a form, and changing roles or deleting users asks the admin for their password again.
- Login, registration, password reset and posting are rate-limited.
- Changing your password logs out your other devices, and the password reset page never reveals who has an account.
- GitHub login never links to an existing account just because the email matches.
- Security headers (including a Content Security Policy) are sent on every page; cookies are HTTPS-only in production.
- `.env` is never committed. `composer audit` and `npm audit` reported no known vulnerabilities on 19 December 2026.
