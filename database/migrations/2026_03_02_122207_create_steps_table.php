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
		Schema::create('steps', function (Blueprint $table): void {
			$table->id();
			$table->timestamps();
			$table->integer('number');
			$table->string('step');
			$table->foreignId('recipe_id')->references('id')->on('recipes')->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		Schema::dropIfExists('steps');
	}
};
