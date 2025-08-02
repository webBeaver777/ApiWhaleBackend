<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\PostStoreRequest;
use Modules\Admin\Http\Requests\PostUpdateRequest;
use Modules\Admin\Http\Resources\PostResource;
use Modules\Post\Models\Post;

class PostController extends Controller
{
    public function index(Request $request)
    {
        return PostResource::collection(Post::latest()->paginate(10));
    }

    public function show(Request $request, Post $post)
    {
        return PostResource::make($post);
    }

    public function store(PostStoreRequest $request)
    {
        // Storage::disk('local')->put('example.jpg', $request->img);

        $instance = new Post;
        $instance->name = $request->name;
        $instance->name_ru = $request->name_ru;
        $instance->body = $request->body;
        $instance->body_ru = $request->body_ru;
        $instance->img = $request->img ?? '';
        $instance->img_ru = $request->img_ru ?? '';
        $instance->date_event = $request->date_event;
        $instance->is_favorite = $request->is_favorite;
        $instance->views = $request->views;
        $instance->is_archive = $request->is_archive;
        $instance->type = $request->type;

        $instance->save();
        $instance->category()->attach($request->categories);

        return response()->json($instance->toArray());
    }

    public function update(PostUpdateRequest $request, int $id)
    {
        $instance = Post::find($id);
        $instance->name = $request->name;
        $instance->name_ru = $request->name_ru;
        $instance->body = $request->body;
        $instance->body_ru = $request->body_ru;
        $instance->img = $request->img ?? '';
        $instance->img_ru = $request->img_ru ?? '';
        $instance->date_event = $request->date_event;
        $instance->is_favorite = $request->is_favorite;
        $instance->views = $request->views;
        $instance->is_archive = $request->is_archive;
        $instance->type = $request->type;

        $instance->save();
        $instance->category()->attach($request->categories);

        return response()->json($instance->toArray());
    }

    public function destroy(Request $request, int $id)
    {
        $instance = Post::find($id);
        $instance->delete();

        return response()->json($id);
    }
}
