<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource {
	protected int $id;
	protected string $title;
	protected string $created_at;
	protected string $updated_at;
	protected User $user;
	protected array $tags;
	protected AnonymousResourceCollection $ingredients;
	protected array $steps;
	protected int $preparation_time;
	protected int $cooking_time;
	public int $servings;
	public string $difficulty;
	public string $image_path;
	public int $user_id;
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array {
		return [
			'id' => $this->id,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
			'title' => $this->title,
			'preparation_time' => $this->preparation_time,
			'cooking_time' => $this->cooking_time,
			'servings' => $this->servings,
			'difficulty' => $this->difficulty,
			'image_path' => $this->image_path,
			'user_id' => $this->user_id,
			'user' => $this->user,
			'ingredients' => IngredientResource::collection($this->ingredients),
			'steps' => $this->steps,
			'tags' => $this->tags,
		];
	}
}
