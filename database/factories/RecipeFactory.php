<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory {
	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array {
		$title = $this->faker->randomElement(['Asian', 'Chinese', 'Thai', 'Spanish', 'Welsh', 'Scottish', 'English', 'African', '']) . ' '
			. $this->faker->randomElement(['BBQ', 'Spicy', 'Hearty', '']) . ' '
			. $this->faker->randomElement(['Pork', 'Chicken Wings', 'Soup', 'Fried Chicken', 'Stew', 'Casserole']) . ' '
			. $this->faker->randomElement(['with Rice', 'with Pasta', 'with Bread', '']);
		$directory = public_path('storage/recipes');
		$scanned_directory = array_diff(scandir($directory), ['..', '.']);

		return [
			'title' => $title,
			'preparation_time' => $this->faker->numberBetween(10, 60),
			'cooking_time' => $this->faker->numberBetween(20, 120),
			'servings' => $this->faker->numberBetween(1, 5),
			'difficulty' => $this->faker->randomElement(['Easy', 'Medium', 'Hard']),
			'user_id' => User::inRandomOrder()->first()->id,
			'image_path' => $scanned_directory[array_rand($scanned_directory)] ?? 'default.jpg',
		];
	}
}
