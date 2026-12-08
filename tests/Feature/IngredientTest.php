<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Measurement;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientTest extends TestCase {
	use RefreshDatabase;

	public function testDeletingARecipeRemovesItsOrphanedIngredients(): void {
		$user = User::factory()->create();
		$recipe = Recipe::factory()->create(['user_id' => $user->id]);
		$other_recipe = Recipe::factory()->create(['user_id' => $user->id]);

		$orphaned_ingredient = Ingredient::factory()->create();
		$shared_ingredient = Ingredient::factory()->create();

		$pivot = ['quantity' => 1, 'measurement' => Measurement::Gram->value, 'order' => 0];

		$recipe->ingredients()->attach($orphaned_ingredient->id, $pivot);
		$recipe->ingredients()->attach($shared_ingredient->id, $pivot);
		$other_recipe->ingredients()->attach($shared_ingredient->id, $pivot);

		$this->actingAs($user)
			->delete(route('recipes.destroy', $recipe))
			->assertRedirect(route('recipes.index'));

		$this->assertModelMissing($recipe);
		$this->assertModelMissing($orphaned_ingredient);
		$this->assertModelExists($shared_ingredient);
		$this->assertDatabaseMissing('recipe_ingredient', ['recipe_id' => $recipe->id]);
	}
}
