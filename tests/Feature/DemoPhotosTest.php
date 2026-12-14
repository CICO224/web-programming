<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoPhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_attaches_photos_to_demo_recipes_without_one(): void
    {
        Storage::fake('public');

        $nasiGoreng = Recipe::factory()->create([
            'title' => 'Nasi Goreng Kampung',
            'image' => null,
        ]);

        $sotoAyam = Recipe::factory()->create([
            'title' => 'Soto Ayam',
            'image' => '',
        ]);

        $unrelated = Recipe::factory()->create([
            'title' => 'Custom Family Recipe',
            'image' => null,
        ]);

        $this->artisan('mealmate:attach-demo-photos')
            ->expectsOutput('Attached demo photos to 2 recipes.')
            ->assertSuccessful();

        $this->assertSame('recipes/nasi-goreng-kampung.jpg', $nasiGoreng->fresh()->image);
        $this->assertSame('recipes/soto-ayam.jpg', $sotoAyam->fresh()->image);
        $this->assertNull($unrelated->fresh()->image);

        Storage::disk('public')->assertExists('recipes/nasi-goreng-kampung.jpg');
        Storage::disk('public')->assertExists('recipes/soto-ayam.jpg');
    }

    public function test_it_does_not_overwrite_an_existing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('recipes/custom-nasi.jpg', 'custom-image-bytes');

        $recipe = Recipe::factory()->create([
            'title' => 'Nasi Goreng Kampung',
            'image' => 'recipes/custom-nasi.jpg',
        ]);

        $this->artisan('mealmate:attach-demo-photos')
            ->expectsOutput('Attached demo photos to 0 recipes.')
            ->assertSuccessful();

        $this->assertSame('recipes/custom-nasi.jpg', $recipe->fresh()->image);
        Storage::disk('public')->assertExists('recipes/custom-nasi.jpg');
        Storage::disk('public')->assertMissing('recipes/nasi-goreng-kampung.jpg');
    }

    public function test_every_demo_recipe_image_exists_in_seeders_images(): void
    {
        $recipes = require database_path('seeders/data/recipes.php');

        $this->assertNotEmpty($recipes);

        foreach ($recipes as $data) {
            $this->assertArrayHasKey('image', $data, "Missing 'image' key for {$data['title']}");
            $this->assertNotEmpty($data['image'], "Empty 'image' value for {$data['title']}");

            $path = database_path("seeders/images/{$data['image']}");
            $this->assertTrue(File::exists($path), "Demo photo file not found: {$path}");
            $this->assertGreaterThan(20 * 1024, File::size($path), "Demo photo file is suspiciously small: {$path}");
        }
    }
}
