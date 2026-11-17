# Presentation checklist

## The day before

- [ ] The live site opens on a phone **and** a laptop (not only on your own Wi-Fi).
- [ ] Log in works with `admin@mealmate.test` and `user@mealmate.test`.
- [ ] Recipe photos are in place (see `database/seeders/images/`).
- [ ] The demo user has a meal plan for **the week of the presentation**. The demo plan is made
      for "the current week" when the data is seeded, so if it's old, open the planner, go back to
      that week and click **Copy last week** until you reach the current week, or re-seed.
- [ ] Backup: a screen recording of the demo flow below, plus the project running locally.
- [ ] Every teammate can explain one part of the code (see "Who explains what").

## Demo flow (about 8 minutes)

1. **Home page (guest)**: the hero search, the categories and "How MealMate works".
2. **Browse**: search "chicken" (it matches ingredients too), then filter to *15 min or less* and
   sort by *Top rated*. Point out that the filters stay in the URL.
3. **Recipe page**: change servings from 4 to 2 and watch the amounts halve. Scroll to the reviews.
4. **Log in** as `user@mealmate.test`.
5. **♡ Save** a recipe, then show **Favorites**.
6. **Leave a review** with the star picker; post again to show it *updates* instead of duplicating.
7. **New recipe**: add a recipe with a photo, two ingredients and two steps. Show a validation
   message by leaving a step empty.
8. **Add to meal plan** from that recipe → **Meal planner**: show the week grid, add another
   recipe with **+ Add**, and change the servings on one meal.
9. **Shopping list**: point out an item that was added up from two recipes and the "For …"
   line under it. Tick a couple of items, reload to show they're saved, then **Download PDF**.
10. **What can I cook?**: type `chicken`, `egg`, `rice` → the best matches and what's missing.
11. **Log in as admin**: dashboard charts, change a user's role, merge two ingredients,
    delete a review.
12. Try to open `/admin` as a normal user → the friendly 403 page.

## Who explains what

| Topic | Show in the code |
|---|---|
| Database design & relationships | `README.md` diagram, `app/Models/Recipe.php`, the migrations |
| Validation | `app/Http/Requests/RecipeRequest.php` |
| Security: who can edit what | `app/Policies/RecipePolicy.php`, `->can(...)` in `routes/web.php`, `EnsureUserIsAdmin` |
| Shopping list maths | `app/Services/ShoppingListBuilder.php` and `tests/Feature/ShoppingListBuilderTest.php` |
| Search & filters | `RecipeController@index`, `scopeSearch` / `scopeSortBy` in `Recipe.php` |
| Interactive parts without page reloads | `resources/js/app.js` (Alpine.js) |
| Hosting | `Dockerfile`, `docker/entrypoint.sh`, `DEPLOYMENT.md` |
| Testing | `php artisan test` (run it live: 90+ tests pass in a few seconds) |

## Likely questions

- **Why a shared ingredients table instead of typing ingredients as text?** So the shopping
  list can add amounts of the same ingredient together, and so "What can I cook?" can match them.
- **How do you stop someone editing another person's recipe?** `RecipePolicy` checks the owner,
  and the routes use `->can('update', 'recipe')`; the tests try it and expect a 403.
- **Why can't users make themselves admin?** `role` isn't in `$fillable` on the User model, so a
  form can't set it. There's a test for it.
- **What happens to uploaded photos when a recipe is deleted?** The file is deleted too.
- **Why Laravel 11 when 12 exists?** It was the course requirement; see the note in `README.md`.
