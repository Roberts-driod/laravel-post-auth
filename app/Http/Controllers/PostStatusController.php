<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostStatus;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
// use App\Http\Requests\Comment\StoreCommentRequest;
// use App\Http\Requests\Comment\UpdateCommentRequest;
use Illuminate\Support\Facades\Gate;

class PostStatusController extends Controller implements HasMiddleware
{
        public static function middleware(){
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $PostStatus = PostStatus::all();
        return $PostStatus;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            "name" => 'required|string|max:50',
            "description" => 'required|string|max:500'
        ]);

        PostStatus::create($data);

        return response()->json($data, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(PostStatus $postStatus)
    {
        return $postStatus;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PostStatus $postStatus)
    {
  //      Gate::authorize('updateStatus', $postStatus);

        $data = $request->validate([
            "name" => 'required|string|max:50',
            "description" => 'required|string|max:500'
        ]);

        $postStatus->update($data);

        return $postStatus;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostStatus $postStatus)
    {

      //  Gate::authorize('updateStatus', $postStatus);

        $postStatus->delete();
        
        return ['message' => "The status ($postStatus->id) has been deleted"];
    }
}
