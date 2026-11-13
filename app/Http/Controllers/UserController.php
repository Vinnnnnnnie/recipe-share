<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\User;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller {
	public function show(User $user) {
		return Inertia::render(
			'Users/Show',
			['user' => $user,
				'recipes' => Inertia::scroll(
					fn () => Recipe::with(
						[
							'user',
							'comments:id,user_id,recipe_id',
							'tags',
							'savedUsers' => function ($query): void {
								$query->select('user_id', 'recipe_id');
							},
						]
					)
						->select(
							'id',
							'title',
							'user_id',
							'created_at',
							'preparation_time',
							'cooking_time',
							'servings',
							'difficulty',
							'image_path'
						)
						->where('user_id', $user->id)
						->orderByDesc('created_at')->paginate()
				),
			]
		);
	}

	public function follow(Request $request): JsonResponse {
		$user_to_follow = $request->id;
		$user = auth()->user();
		if ($user->id === $user_to_follow) {
			return response()->json("You can't follow yourself.", 401);
		}

		$user->following()->attach($user_to_follow);
		return response()->json('User Followed!');
	}

	public function unfollow(Request $request) {
		$user_to_unfollow = $request->id;
		$user = auth()->user();
		if ($user->id === $user_to_unfollow) {
			return response()->json("You can't unfollow yourself.", 401);
		}
		$user->following()->detach($user_to_unfollow);
		return response()->json('User Unfollowed!');
	}

	public function edit() {
		return Inertia::render('Users/Edit');
	}

	/**
	 * @throws \Throwable
	 */
	public function addSavedRecipe(Recipe $recipe) {
		$user = auth()->user();
		DB::transaction(function () use ($recipe, $user) {
			if ($user->id !== $recipe->user_id) {
				$recipe->user->addReputation(1);
			}
			$user->savedRecipes()->attach($recipe->id);
		});

		return response()->json('Added to your saved recipes!');
	}

	/**
	 * @throws \Throwable
	 */
	public function removeSavedRecipe(Recipe $recipe) {
		$user = auth()->user();
		DB::transaction(function () use ($recipe, $user) {
			$user->savedRecipes()->detach($recipe->id);
			if ($user->id !== $recipe->user_id) {
				$recipe->user->subtractReputation(1);
			}
		});
		return response()->json('Removed from your saved recipes!');
	}

	public function savedRecipes() {
		return Inertia::render(
			'Users/SavedRecipes',
			['recipes' => Inertia::scroll(
				fn () => auth()
					->user()
					->savedRecipes()
					->with(
						[
							'user',
							'comments' => function ($query): void {
								$query->select('id', 'user_id', 'recipe_id');
							},
							'savedUsers' => function ($query): void {
								$query->select('user_id', 'recipe_id');
							},
							'tags',
						]
					)
					->orderByDesc('created_at')
					->paginate()
			)]
		);
	}

	public function update(Request $request) {
		if ($request->image) {
			$image_path = $request->image->store("users", 'public');
			$image_path = str_replace('users/', '', $image_path);
			$request->merge(['image_path' => $image_path]);
		}
		$validated = $request->validate([
			'first_name' => 'required|string|max:32',
			'last_name' => 'required|string|max:32',
			'bio' => 'nullable|string|max:255',
			'image_path' => 'string',
		]);
		$user = User::find(auth()->user()->id);

		$user->update($validated);
		$user->refresh();
		return redirect()->route('users.show', $user)->with('success', 'Profile updated successfully!');
	}

	public function settings() {
		return Inertia::render('Users/Settings');
	}
}
