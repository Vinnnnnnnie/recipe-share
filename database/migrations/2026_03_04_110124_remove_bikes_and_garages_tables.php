<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void {
		Schema::dropIfExists('bikes');
		Schema::dropIfExists('garages');
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void {
		//
	}
};
