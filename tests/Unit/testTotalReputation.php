<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class testTotalReputation extends TestCase {
	/**
	 * A basic unit test example.
	 */
	public function test_example(): void {
		$user = new User();
		$this->assertEquals(10, $user->totalReputation());
	}
}
