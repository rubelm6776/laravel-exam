<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return PostResource::collection(
            Post::with(['author','category'])->paginate(10)
        );
    }

    public function store(StorePostRequest $request)
    {

        $post = Post::create([
            ...$request->validated(),
            'user_id' => auth()->id()
        ]);
        return new PostResource($post);
    }

    public function show(Post $post)
    {
        return new PostResource($post->load(['author','category']));
    }

    public function update(StorePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        $post->delete();

        return response()->json(['message' => 'Deleted'], 204);
    }
}

