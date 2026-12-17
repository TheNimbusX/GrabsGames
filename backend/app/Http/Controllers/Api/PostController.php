<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->query('per_page', 9), 1), 24);
        $query = Post::published()->with('game');

        if ($game = $request->query('game')) {
            $query->whereHas('game', fn ($q) => $q->where('slug', $game));
        }

        return PostResource::collection($query->paginate($perPage));
    }

    public function show(string $slug): PostResource
    {
        $post = Post::published()->with('game')->where('slug', $slug)->firstOrFail();

        return (new PostResource($post))->full();
    }
}
