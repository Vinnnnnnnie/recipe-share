<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Measurement;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 */
	public function run(): void {
		$ingredients = Ingredient::all();

		Recipe::factory()
			->count(20)
			->create()
			->each(function (Recipe $recipe) use ($ingredients): void {
				$pivot_data = [];
				foreach ($ingredients as $index => $ingredient) {
					$pivot_data[$ingredient->id] = [
						'order' => $index,
						'quantity' => random_int(1, 500),
						'measurement' => fake()->randomElement(Measurement::class),
					];
				}
				$recipe->ingredients()->attach($pivot_data);
			});

	}
}
