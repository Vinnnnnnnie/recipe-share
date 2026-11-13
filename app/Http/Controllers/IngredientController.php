<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\IngredientResource;
use App\Models\Ingredient;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IngredientController extends Controller {
	public function searchByTerm(string $term): AnonymousResourceCollection {
		$ingredients = Ingredient::searchByTerm($term);

		return IngredientResource::collection($ingredients);
	}
	//
}
