<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Requests\Comment\UpdateCommentRequest;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller implements HasMiddleware
{
        public static function middleware(){
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }

    /**
     * Display a listing of the resource.
     */

        public function index(Request $request, Post $post,  Comment $comment)
        {

        $user = $request->user();
        $userId = $user ? $user->id : null;

        $isAuthor = $userId && $userId === $post->user_id;

        if (!$isAuthor) {
                return $post->load(['comments' => function ($query) {
                    $query->whereNull('flagged_at');
                }]);
            }

            return $post->load('comments');

        }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request, Post $post)
    {
        $user = $request->user()->id;

        if ($post->user_id !== $user->id && $post->status->name !== 'published') {
             abort(403, 'You cannot comment on this post');
        }

        $comment = Comment::create([
            'content' => $request->validated()['content'],
            'user_id' => $request->user()->id,
            'post_id' => $post->id
        ]);

        return response()->json($comment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post, Comment $comment)
    {
        return [
            'post_id' => $post->id,
            "comment" => $comment
        ];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Post $post ,  Comment $comment)
    {
        Gate::authorize('update', $comment);

        $comments = $request->validated();

        $comment->update($comments);

        return $comment;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post, Comment $comment)
    {

        Gate::authorize('update', $comment);

        $comment->delete();
        return ['message' => "The comment ($comment->id) has been deleted"];
    }

            public function flag(Request $request,  Post $post, Comment $comment)
        {

            if ($comment->post_id !== $post->id) {
                abort(400, 'Comment does not belong to this post');
            }

            if ($request->user()->id !== $post->user_id) {
                abort(403, 'Only post author can flag comments');
            }

            $comment->flagged_at = now();
            $comment->save();

            return response()->json(['message' => 'Comment flagged', 'comment' => $comment, "sometest" => $post]);
        }

}
