<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\Step;
use Illuminate\Database\Eloquent\Factories\Factory\Faker;
use Illuminate\Database\Seeder;

class StepSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 */
	public function run(): void {
		$recipes = Recipe::all();
		$counter = 0;
		foreach ($recipes as $recipe) {
			for ($counter = 0; $counter < random_int(1, 8) ;$counter++) {
				Step::factory()->count(1)->create(
					[
						'recipe_id' => $recipe->id,
						'number' => $counter,
					]
				);
			}

		}
	}
}
