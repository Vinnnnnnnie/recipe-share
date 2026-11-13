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

	public function test_recipes_can_be_deleted(): void {
		// $this->seed();
		// $user = User::factory()->createOne();

		$recipe = Recipe::factory()->create();
		$recipe->delete();
		$this->assertModelMissing($recipe);

	}

	public function test_recipes_can_be_created(): void {
		// $user = User::factory()->createOne();

		// $recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$recipe = Recipe::factory()->create();

		$this->assertModelExists($recipe);

	}

	public function test_recipes_can_be_updated(): void {
		// $user = User::factory()->createOne();

		$recipe = Recipe::factory()->create();
		$recipe->update(
			[
				'title' => 'Recipe that has been updated',
			]
		);
		$this->assertDatabaseHas('recipes', [
			'title' => 'Recipe that has been updated',
		]);

	}

	public function test_recipes_can_be_saved(): void {
		$user = User::factory()->create();
		$owner = User::factory()->create();
		$recipeToSave = Recipe::factory()->create(['user_id' => $owner->id]);
		$response = $this->actingAs($user)->post(route('users.addSavedRecipe', ['recipe' => $recipeToSave]));
		$response->assertStatus(200);
		$response->assertContent('"Added to your saved recipes!"');
	}

	public function test_recipes_can_be_unsaved(): void {
		$user = User::factory()->create();
		$owner = User::factory()->create();
		$recipeToSave = Recipe::factory()->create(['user_id' => $owner->id]);
		$response = $this->actingAs($user)->delete(route('users.removeSavedRecipe', ['recipe' => $recipeToSave]));
		$response->assertStatus(200);
		$response->assertContent('"Removed from your saved recipes!"');
	}

	public function test_show_returns_recipe(): void {
		$user = User::factory()->createOne();

		$recipe = Recipe::factory()->create();
		$response = $this->actingAs($user)->get(route('recipes.show', ['recipe' => $recipe]));

		$response->assertSee($recipe->title);
	}

	public function test_edit_recipe(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$response = $this->actingAs($user)->get(route('recipes.edit', ['recipe' => $recipe]));
		$response->assertStatus(200);
	}
	public function test_search_returns_recipe(): void {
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
