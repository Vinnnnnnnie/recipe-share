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
		Schema::table('users', function (Blueprint $table): void {
			$table->string('first_name')->default('First');
			$table->string('last_name')->default('Last');
			$table->removeColumn('name');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		Schema::table('users', function (Blueprint $table): void {
			$table->string('name')->default('Name');
			$table->removeColumn('first_name');
			$table->removeColumn('last_name');
		});
	}
};
