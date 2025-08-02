<?php

namespace Modules\Post\Services;

use Illuminate\Http\Request;
use Modules\Post\Models\PostComment;

class PostCommentService
{
    public function index($request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        return PostComment::query()
            ->where('post_id', $request->post_id)
            ->with('author')
            ->with(['answers.user'])
            ->paginate($request->perPage ?? 10, ['*'], 'page', $request->page)
            ->appends(request()->query());
    }

    public function store($request)
    {
        $request->validate([
            'content' => 'required|string|min:5',
            'post_id' => 'required|exists:posts,id',
        ]);

        return PostComment::query()
            ->create([
                'content' => $request->content,
                'user_id' => auth()->id(),
                'post_id' => $request->post_id,
            ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'content' => 'required|string|min:5',
            'comment_id' => 'required|integer|exists:post_comments,id',
        ]);

        $postComment = PostComment::query()
            ->where('id', $request->comment_id)
            ->first();

        if (auth()->id() === $postComment->user_id) {
            $postComment
                ->update([
                    'content' => $request->content,
                ]);
        }

        return $postComment;
    }

    public function destroy($comment_id)
    {
        $postComment = PostComment::query()
            ->where('id', $comment_id)
            ->first();

        if (isset($postComment) && auth()->id() === $postComment->user_id) {
            $postComment->delete();

            return response()->json(['message' => 'Comment delete']);
        }

        return response()->json(['message' => 'Error delete, comment does not exist']);
    }
}
