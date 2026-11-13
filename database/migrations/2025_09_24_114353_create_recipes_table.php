<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void {
		Schema::create('recipes', function (Blueprint $table): void {
			$table->id();
			$table->timestamps();
			$table->string('title');
			$table->text('ingredients');
			$table->text('instructions');
			$table->integer('preparation_time'); // in minutes
			$table->integer('cooking_time'); // in minutes
			$table->integer('servings');
			$table->enum('difficulty', ['Easy', 'Medium', 'Hard']); // e.g., Easy, Medium, Hard
			$table->string('image_path')->nullable()->default('no-recipe.png');
			$table->foreignId('user_id')->constained()->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		Schema::dropIfExists('recipes');
	}
};
