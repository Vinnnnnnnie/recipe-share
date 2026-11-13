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
		Schema::table('recipes', function (Blueprint $table): void {
			$table->dropColumn('ingredients');
			$table->dropColumn('instructions');

		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		Schema::table('recipes', function (Blueprint $table): void {
			$table->string('ingredients');
			$table->string('instructions');
		});
	}
};
