<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 */
	public function run(): void {
		Comment::factory()->count(200)->create();
	}
}
