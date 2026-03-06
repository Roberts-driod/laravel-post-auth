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
    public function index(Post $post)
    {
        $comment = Comment::all();
        return $comment;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request, Post $post)
    {

        $comment = Comment::create([
            'content' => $request->validated()['content'],
            'user_id' => auth()->id(),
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

}
