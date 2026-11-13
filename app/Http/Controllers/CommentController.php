<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller {
	public function store(Request $request) {
		$comment_max_length = Comment::COMMENT_MAX_LENGTH;
		$request->validate([
			'recipe_id' => 'required|exists:recipes,id',
			'comment' => "required|string|max:$comment_max_length",
		]);

		Comment::create([
			'recipe_id' => $request->input('recipe_id'),
			'user_id' => auth()->user()->id,
			'comment' => $request->input('comment'),
		]);
		User::addReputationToUser(auth()->user(), 1);
		$recipe_owner = Recipe::find($request->input('recipe_id'), 'user_id');
		User::addReputationToUser($recipe_owner->user_id, 1);

		return redirect()->back()->with('success', 'Comment added successfully!');
	}

	public function destroy(Comment $comment) {
		if ($comment->user_id === auth()->user()->id) {
			User::subtractReputationFromUser($comment->user_id, 1);
			$recipe_owner = Recipe::find($comment->recipe_id, 'user_id');
			User::subtractReputationFromUser($recipe_owner->user_id, 1);

			$comment->delete();
			return response()->json('Comment deleted!');
		} else {
			return response()->json('Operation not permitted!');
		}
	}
}
