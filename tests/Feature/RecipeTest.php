<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeTest extends TestCase {
	use RefreshDatabase;
	protected $seed = true;

	public function testRecipesCanBeDeleted(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$recipe->delete();
		$this->assertModelMissing($recipe);

	}

	public function testRecipesCanBeCreated(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);

		$this->assertModelExists($recipe);

	}

	public function testRecipesCanBeUpdated(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$recipe->update(
			[
				'title' => 'Recipe that has been updated',
			]
		);
		$this->assertDatabaseHas('recipes', [
			'title' => 'Recipe that has been updated',
		]);

	}

	public function testRecipesCanBeSaved(): void {
		$user = User::factory()->create();
		$owner = User::factory()->create();
		$recipe_to_save = Recipe::factory()->create(['user_id' => $owner->id]);
		$response = $this->actingAs($user)->post(route('users.addSavedRecipe', ['recipe' => $recipe_to_save]));
		$response->assertStatus(200);
		$response->assertContent('"Added to your saved recipes!"');
	}

	public function testRecipesCanBeUnsaved(): void {
		$user = User::factory()->create();
		$owner = User::factory()->create();
		$recipe_to_save = Recipe::factory()->create(['user_id' => $owner->id]);
		$response = $this->actingAs($user)->delete(route('users.removeSavedRecipe', ['recipe' => $recipe_to_save]));
		$response->assertStatus(200);
		$response->assertContent('"Removed from your saved recipes!"');
	}

	public function testRecipesCanBeRecipe(): void {
		$user = User::factory()->createOne();

		$recipe = Recipe::factory()->create();
		$response = $this->actingAs($user)->get(route('recipes.show', ['recipe' => $recipe]));

		$response->assertSee($recipe->title);
	}

	public function testEditRecipe(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$response = $this->actingAs($user)->get(route('recipes.edit', ['recipe' => $recipe]));
		$response->assertStatus(200);
	}
	public function testSearchReturnsRecipe(): void {
		$user = User::factory()->createOne();
		$title = 'Search term you cant guess';
		Recipe::factory()->create([
			'title' => $title,
		]);
		$response = $this->actingAs($user)->get(route('recipes.search', ['term' => $title]));
		$response->assertStatus(200);
		$response->assertSee($title);
	}

}
