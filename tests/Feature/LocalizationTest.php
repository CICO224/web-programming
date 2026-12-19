<?php

namespace Tests\Feature;

use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_site_is_english_by_default(): void
    {
        $this->get('/')->assertOk()->assertSee('How MealMate works')->assertSee('<html lang="en">', false);
    }

    public function test_choosing_indonesian_is_remembered_in_a_cookie(): void
    {
        $this->from('/recipes')->post('/locale', ['locale' => 'id'])
            ->assertRedirect('/recipes')
            ->assertCookie('locale', 'id');

        $this->withCookie('locale', 'id')->get('/')
            ->assertSee('Cara kerja MealMate')
            ->assertSee('<html lang="id">', false);
    }

    public function test_unknown_languages_are_rejected_or_ignored(): void
    {
        $this->post('/locale', ['locale' => 'xx'])->assertSessionHasErrors('locale');
        $this->withCookie('locale', '../../etc')->get('/')->assertOk()->assertSee('How MealMate works');
    }

    public function test_every_member_page_opens_in_indonesian(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->for($user)->create();
        MealPlan::factory()->for($user)->for($recipe)->create(['date' => now()]);

        $this->actingAs($user)->withCookie('locale', 'id');

        foreach ([
            '/' => 'Resep terbaru',
            '/recipes' => 'Cari resep',
            "/recipes/{$recipe->slug}" => 'Bahan-bahan',
            '/recipes/create' => 'Terbitkan resep',
            "/recipes/{$recipe->slug}/edit" => 'Simpan perubahan',
            '/my-recipes' => 'Resep saya',
            '/favorites' => 'Belum ada favorit',
            '/planner' => 'Kosongkan minggu',
            '/shopping-list' => 'Daftar belanja',
            '/profile' => 'Pengaturan akun',
        ] as $url => $text) {
            $this->get($url)->assertOk()->assertSee($text);
        }
    }

    public function test_validation_messages_are_translated(): void
    {
        $this->withCookie('locale', 'id')->post('/register', [])
            ->assertSessionHasErrors(['name' => 'Nama wajib diisi.', 'password' => 'Kata sandi wajib diisi.']);
    }

    public function test_every_translated_text_has_an_indonesian_version(): void
    {
        $translated = json_decode(File::get(lang_path('id.json')), true, flags: JSON_THROW_ON_ERROR);
        $missing = [];

        foreach ([...File::allFiles(resource_path('views')), ...File::allFiles(app_path())] as $file) {
            preg_match_all('/(?:__|trans_choice)\((?:\'((?:[^\'\\\\]|\\\\.)*)\'|"([^"$]*)")/', $file->getContents(), $found, PREG_SET_ORDER);

            foreach ($found as $match) {
                $key = stripslashes($match[1] !== '' ? $match[1] : $match[2]);

                // "auth.failed" style keys live in lang/id/*.php.
                if (! preg_match('/^[a-z]+\.[a-z]+$/', $key) && ! isset($translated[$key])) {
                    $missing[] = $key;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)));
    }
}
