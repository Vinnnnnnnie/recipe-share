<?php

declare(strict_types=1);

namespace App\Models;

use App\Measurement;
use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class Ingredient extends Model {
	/** @use HasFactory<IngredientFactory> */
	use HasFactory;

	protected $fillable = ['name', 'recipe_id', 'number', 'measurement', 'quantity'];

	public function recipes(): BelongsToMany {
		return $this->belongsToMany(Recipe::class, 'recipe_ingredient', 'ingredient_id', 'recipe_id');
	}


	protected function casts(): array {
		return [
			'measurement' => Measurement::class,
		];
	}

	public static function addIngredientsToRecipe(Recipe $recipe, Request $request): \Illuminate\Http\JsonResponse {
		// Validation
		$validated = $request->validate(
			[
				'ingredients' => 'required|array|min:1',
				'ingredients.*.name' => 'required|string|max:64',
				'ingredients.*.quantity' => 'required|numeric|min:0',
				'ingredients.*.measurement' => [Rule::enum(Measurement::class)],
			],
			[
				'ingredients.required' => 'Please add at least one ingredient.',
				'ingredients.min' => 'Please add at least one ingredient.',
				'ingredients.*.name.required' => 'Please enter an ingredient name.',
				'ingredients.*.name.max' => 'Ingredient names cannot be longer than 64 characters.',
				'ingredients.*.quantity.required' => 'Please enter a quantity.',
				'ingredients.*.quantity.numeric' => 'Quantity must be a number.',
				'ingredients.*.quantity.min' => 'Quantity cannot be negative.',
				'ingredients.*.measurement' => 'Please choose a unit.',
			]
		);


		$counter = 0;
		foreach ($validated['ingredients'] as $ingredient) {
			// Does ingredient already exist?
			$ingredient_model = Ingredient::firstOrCreate(['name' => $ingredient['name']]);

			// Attach the recipe to the pivot table and add the additional info
			$ingredient_model->recipes()->attach($recipe->id, [
				'quantity' => $ingredient['quantity'],
				'measurement' => $ingredient['measurement'],
				'order' => $counter
			]);

			$counter++;
		}
		return response()->json(['status' => 'ok', 'msg' => 'Ingredients added successfully.']);
	}

	public static function searchByTerm(string $term): Collection {
		return Ingredient::query()
			->select('id', 'name')
			->where('name', 'LIKE', "%{$term}%")
			->orderBy('name')
			->limit(10)
			->get();
	}

	/**
	 * Delete the given ingredients that are no longer linked to any recipe.
	 * todo: this is bad I think.
	 * @param Collection<int, int> $ids
	 */
	public static function deleteOrphaned(Collection $ids): void {
		Ingredient::query()
			->whereIn('id', $ids)
			->doesntHave('recipes')
			->delete();
	}
}
