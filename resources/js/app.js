import './bootstrap';

import Alpine from 'alpinejs';

/*
 * Light / dark mode (Tailwind's `class` strategy). The visitor picks
 * "light", "dark" or "system" (follow the OS) with <x-theme-toggle>; the
 * choice is kept in localStorage. A tiny script in layouts/partials/head
 * applies it before the first paint so the page never flashes the wrong theme.
 */
const THEME_KEY = 'mealmate-theme';
const media = window.matchMedia('(prefers-color-scheme: dark)');

function storedTheme() {
    try {
        const value = localStorage.getItem(THEME_KEY);
        return value === 'light' || value === 'dark' ? value : 'system';
    } catch (error) {
        return 'system';
    }
}

function applyTheme(mode) {
    document.documentElement.classList.toggle('dark', mode === 'dark' || (mode === 'system' && media.matches));
}

Alpine.store('theme', {
    mode: storedTheme(),

    set(mode) {
        this.mode = mode;
        try {
            mode === 'system' ? localStorage.removeItem(THEME_KEY) : localStorage.setItem(THEME_KEY, mode);
        } catch (error) {
            // Private mode / storage blocked: the choice just lasts for this page.
        }
        applyTheme(mode);
    },
});

applyTheme(Alpine.store('theme').mode);
// Follow the OS live while on "system"; keep other open tabs in step.
media.addEventListener('change', () => applyTheme(Alpine.store('theme').mode));
window.addEventListener('storage', (event) => {
    if (event.key === THEME_KEY) {
        Alpine.store('theme').mode = storedTheme();
        applyTheme(Alpine.store('theme').mode);
    }
});

/*
 * Friendly amounts: 0.5 -> "½", (3, "clove") -> "3 cloves".
 * Same rules as app/Support/Quantity.php; keep the two in sync.
 */
const FRACTIONS = { '0.25': '¼', '0.33': '⅓', '0.5': '½', '0.67': '⅔', '0.75': '¾' };
const PLURAL_UNITS = ['clove', 'slice', 'can', 'cup', 'pinch'];

function formatNumber(value) {
    value = Math.round(value * 100) / 100;
    const whole = Math.floor(value);
    const rest = String(Math.round((value - whole) * 100) / 100);

    if (FRACTIONS[rest]) {
        return (whole || '') + FRACTIONS[rest];
    }

    return value >= 10 ? String(Math.round(value)) : String(value);
}

function formatQuantity(quantity, unit) {
    if (quantity === null || quantity === undefined) {
        return '';
    }
    if (!unit) {
        return formatNumber(quantity);
    }
    const plural = unit === 'pinch' ? 'pinches' : unit + 's';
    const unitText = quantity > 1 && PLURAL_UNITS.includes(unit) ? plural : unit;

    return formatNumber(quantity) + ' ' + unitText;
}

/*
 * Ingredient + step rows on the recipe form. Rows can be added,
 * removed and moved without reloading the page.
 */
let keyCounter = 0;
const nextKey = () => ++keyCounter;

Alpine.data('recipeForm', ({ ingredients, steps, errors }) => ({
    ingredients: ingredients.length
        ? ingredients.map((row) => ({ key: nextKey(), ...row }))
        : [{ key: nextKey(), name: '', quantity: '', unit: 'g', note: '' }],
    steps: (steps.length ? steps : ['']).map((text) => ({ key: nextKey(), text })),
    errors,

    addIngredient() {
        this.ingredients.push({ key: nextKey(), name: '', quantity: '', unit: 'g', note: '' });
        this.$nextTick(() => this.$refs.ingredientList.querySelector('li:last-child input')?.focus());
    },
    removeIngredient(index) {
        this.ingredients.splice(index, 1);
    },
    moveIngredient(index, direction) {
        const target = index + direction;
        if (target < 0 || target >= this.ingredients.length) return;
        [this.ingredients[index], this.ingredients[target]] = [this.ingredients[target], this.ingredients[index]];
    },
    addStep() {
        this.steps.push({ key: nextKey(), text: '' });
        this.$nextTick(() => this.$refs.stepList.querySelector('li:last-child textarea')?.focus());
    },
    removeStep(index) {
        this.steps.splice(index, 1);
    },
    /*
     * Drag-to-reorder with a grip handle (pointer events: mouse, pen and touch).
     * The row under the pointer's vertical position takes the dragged row's
     * place as it moves. Keyboard users keep the move up/down buttons.
     */
    dragging: null,
    startDrag(list, index, event) {
        event.preventDefault();
        const container = event.currentTarget.closest('ol');
        const key = this[list][index].key;
        this.dragging = key;

        const move = (e) => {
            const rows = [...container.children].filter((el) => el.tagName === 'LI');
            const from = this[list].findIndex((row) => row.key === key);
            const to = rows.filter((li, i) => {
                if (i === from) return false;
                const box = li.getBoundingClientRect();
                return e.clientY > box.top + box.height / 2;
            }).length;
            if (to !== from) {
                const [row] = this[list].splice(from, 1);
                this[list].splice(to, 0, row);
            }
        };
        const end = () => {
            this.dragging = null;
            window.removeEventListener('pointermove', move);
            window.removeEventListener('pointerup', end);
            window.removeEventListener('pointercancel', end);
        };
        window.addEventListener('pointermove', move);
        window.addEventListener('pointerup', end);
        window.addEventListener('pointercancel', end);
    },
    moveStep(index, direction) {
        const target = index + direction;
        if (target < 0 || target >= this.steps.length) return;
        [this.steps[index], this.steps[target]] = [this.steps[target], this.steps[index]];
    },
    error(field) {
        return this.errors[field]?.[0] ?? null;
    },
}));

/*
 * Servings scaler on the recipe page: change 4 servings to 2 and
 * every amount is halved.
 */
Alpine.data('servingsScaler', (baseServings) => ({
    base: baseServings,
    servings: baseServings,

    scaled(quantity, unit) {
        if (quantity === null) return '';
        return formatQuantity((quantity * this.servings) / this.base, unit);
    },
    change(by) {
        this.servings = Math.min(50, Math.max(1, this.servings + by));
    },
}));

/*
 * Heart button: saves/unsaves a recipe in the background, without
 * reloading the page. The heart fills in straight away and flips back
 * if the request fails.
 */
Alpine.data('favoriteButton', ({ favorited, count, url }) => ({
    favorited,
    count,
    busy: false,

    async toggle() {
        if (this.busy) return;
        this.busy = true;
        const wasFavorited = this.favorited;
        this.favorited = !wasFavorited;

        try {
            const response = await window.axios({ method: wasFavorited ? 'delete' : 'post', url });
            this.favorited = response.data.favorited;
            this.count = response.data.count;
        } catch (error) {
            this.favorited = wasFavorited;
        } finally {
            this.busy = false;
        }
    },
}));

/*
 * Meal planner: the "Add a recipe" pop-up. One pop-up is shared by every
 * slot; clicking "+ Add" in a slot opens it for that day and meal.
 */
Alpine.data('mealPicker', (recipes) => ({
    recipes,
    open: false,
    date: '',
    meal: '',
    slotLabel: '',
    search: '',
    selected: null,
    servings: 2,

    show(date, meal, slotLabel) {
        Object.assign(this, { date, meal, slotLabel, search: '', selected: null, open: true });
        this.$nextTick(() => this.$refs.search.focus());
    },
    choose(recipe) {
        this.selected = recipe;
        this.servings = recipe.servings;
    },
    get filtered() {
        const term = this.search.trim().toLowerCase();
        return term ? this.recipes.filter((r) => r.title.toLowerCase().includes(term)) : this.recipes;
    },
}));

/*
 * Shopping list checkboxes. Ticks are saved in the background so they
 * are still there when the list is opened on another device. Checked items
 * automatically move to the bottom "In your basket" group.
 */
Alpine.data('shoppingList', ({ week, items, checked, url }) => ({
    items,
    checked: Object.fromEntries(checked.map((key) => [key, true])),

    async toggle(key) {
        const isChecked = !this.checked[key];
        this.checked[key] = isChecked;
        try {
            await window.axios.post(url, { week, key, checked: isChecked });
        } catch (error) {
            this.checked[key] = !isChecked;
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Could not save that tick. Please try again.' } }));
        }
    },
    get remainingItems() {
        return this.items.filter((item) => !this.checked[item.key]);
    },
    get checkedItems() {
        return this.items.filter((item) => this.checked[item.key]);
    },
    get doneCount() {
        return this.checkedItems.length;
    },
}));

/*
 * First-run welcome modal shown once after login until dismissed.
 */
Alpine.data('onboardingModal', () => ({
    open: false,
    step: 1,

    init() {
        try {
            if (!localStorage.getItem('mm_onboarded')) {
                this.open = true;
            }
        } catch (error) {
            // Storage unavailable: skip auto-opening.
        }
    },
    next() {
        if (this.step < 3) {
            this.step++;
        } else {
            this.finish();
        }
    },
    finish() {
        this.open = false;
        try {
            localStorage.setItem('mm_onboarded', '1');
        } catch (error) {
            // Storage unavailable.
        }
    },
}));

/*
 * Toast center: floating, auto-dismissing messages at the top of the page.
 * Seeded with the request's flash message (if any); other code can raise
 * one at any time with window.dispatchEvent(new CustomEvent('toast', {
 * detail: { type: 'success' | 'error', message: '...' } })).
 */
let toastKey = 0;

Alpine.data('toastCenter', (initial = []) => ({
    toasts: initial.map((toast) => ({ key: ++toastKey, ...toast })),

    init() {
        this.toasts.forEach((toast) => {
            setTimeout(() => this.dismiss(toast.key), toast.type === 'error' ? 8000 : 5000);
        });
        window.addEventListener('toast', (event) => this.push(event.detail));
    },
    push({ type = 'success', message }) {
        const toast = { key: ++toastKey, type, message };
        this.toasts.push(toast);
        setTimeout(() => this.dismiss(toast.key), type === 'error' ? 8000 : 5000);
    },
    dismiss(key) {
        this.toasts = this.toasts.filter((toast) => toast.key !== key);
    },
}));

/*
 * Ingredient autocomplete. Any <input list="..." data-suggest="/ingredients/suggest">
 * fills its <datalist> from the server as you type (debounced, stale requests
 * cancelled, answers cached), instead of shipping every ingredient name in the page.
 */
const suggestCache = new Map();
let suggestTimer = null;
let suggestController = null;

document.addEventListener('input', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.dataset.suggest || !input.list) return;

    const term = input.value.trim().slice(0, 50);
    clearTimeout(suggestTimer);
    if (term === '') return;

    suggestTimer = setTimeout(async () => {
        const key = term.toLowerCase();
        let names = suggestCache.get(key);

        if (!names) {
            suggestController?.abort();
            suggestController = new AbortController();
            try {
                const response = await window.axios.get(input.dataset.suggest, { params: { q: term }, signal: suggestController.signal });
                names = response.data.data;
                suggestCache.set(key, names);
            } catch (error) {
                return; // cancelled, offline or rate-limited: just no suggestions this time
            }
        }

        input.list.replaceChildren(...names.map((name) => Object.assign(document.createElement('option'), { value: name })));
    }, 150);
});
window.Alpine = Alpine;

Alpine.start();
