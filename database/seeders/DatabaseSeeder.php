<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder {
	/**
	 * Seed the application's database.
	 */
	public function run(): void {
		// User::factory(10)->create();
		$this->call(UserSeeder::class);
		$this->call(IngredientSeeder::class);
		$this->call(RecipeSeeder::class);
		$this->call(StepSeeder::class);
		$this->call(TagSeeder::class);
		$this->call(CommentSeeder::class);
	}
}
