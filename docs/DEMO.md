# Presentation checklist

## The day before

- [ ] The live site opens on a phone **and** a laptop (not only on your own Wi-Fi).
- [ ] Log in works with `admin@mealmate.test` and `user@mealmate.test`.
- [ ] The demo user has a few meals planned for **the week you will show**. The demo plan is made for
      the week when the data was seeded, so add some meals if that week has passed.
- [ ] Backup: the spare slides at the end of the deck, plus the project running locally.
- [ ] Every teammate can explain one part of the code (see "Show it in the code").

## Demo flow (about 3 minutes, same steps as the slides)

1. **Find**: search "chicken" (it matches ingredients too), open a recipe, change the servings and
   watch the amounts change, then save it with ♡.
2. **Plan**: open the **Planner**, go to next week and add three meals with **+ Add**.
3. **Shop**: open the **Shopping list**, point out an ingredient added up from two recipes, tick a
   few items and reload to show they are saved.
4. **Admin**: log in as admin, show the dashboard, then the reviews page.

If there is time: switch the language to Bahasa Indonesia, post a recipe with an empty step to show
validation, or open `/admin` as a normal user to show the 403 page.

## Show it in the code

| Topic | Where |
|---|---|
| Database design & relationships | `README.md` diagram, `app/Models/Recipe.php`, the migrations |
| Validation | `app/Http/Requests/RecipeRequest.php` |
| Security: who can edit what | `app/Policies/RecipePolicy.php`, `->can(...)` in `routes/web.php`, `EnsureUserIsAdmin` |
| Shopping list maths | `app/Services/ShoppingListBuilder.php` and `tests/Feature/ShoppingListBuilderTest.php` |
| Search & filter | `RecipeController@index`, `scopeSearch` in `Recipe.php` |
| Localization | `SetLocale`, `LocaleController`, `lang/id.json` |
| GitHub login | `GithubController`, `tests/Feature/Auth/GithubLoginTest.php` |
| Interactive parts without page reloads | `resources/js/app.js` (Alpine.js) |
| Hosting | `Dockerfile`, `docker/entrypoint.sh`, `DEPLOYMENT.md` |
| Testing | `php artisan test` |

## Likely questions

- **Why a shared ingredients table instead of typing ingredients as text?** So the shopping list can
  add amounts of the same ingredient together, and search can find recipes by ingredient.
- **How do you stop someone editing another person's recipe?** `RecipePolicy` checks the owner, and
  the routes use `->can('update', 'recipe')`; the tests try it and expect a 403.
- **Why can't users make themselves admin?** `role` isn't in `$fillable` on the User model, so a form
  can't set it. There's a test for it.
- **What happens to uploaded photos when a recipe is deleted?** The file is deleted too.
- **Why doesn't GitHub login link to an account with the same email?** MealMate doesn't verify emails,
  so someone could register your address first and then share your account.
