<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory {
	/**
	 * The current password being used by the factory.
	 */
	protected static ?string $password;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array {
		$directory = public_path('storage/users');
		$scanned_directory = array_diff(scandir($directory), ['..', '.']);
		return [
			'username' => fake()->userName(),
			'first_name' => fake()->firstName(),
			'last_name' => fake()->lastName(),
			'email' => fake()->unique()->safeEmail(),
			'bio' => fake()->text(random_int(30, 100)),
			'email_verified_at' => now(),
			'password' => static::$password ??= Hash::make('password'),
			'remember_token' => Str::random(10),
			'image_path' => $scanned_directory[array_rand($scanned_directory)] ?? 'default.jpg',
			'reputation' => random_int(0, 100),
		];
	}

	/**
	 * Indicate that the model's email address should be unverified.
	 */
	public function unverified(): static {
		return $this->state(fn (array $attributes) => [
			'email_verified_at' => null,
		]);
	}
}
