<?php

declare(strict_types=1);

namespace Modules\Post\Services;

use App\Facades\UserAction;
use Illuminate\Support\Facades\Cache;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostLike;

class PostService
{
    public function incrementViews(Post $post): void
    {
        $post->increment('views');

        UserAction::make('post.view')
            ->user(auth()->user())
            ->execute();
    }

    public function manageLikes(Post $post): bool
    {
        $user_id = auth()->id();

        $likeModel = $post->likes()->where([
            'user_id' => $user_id,
        ]);

        Cache::forget(sprintf('post.%s', $post->id));

        $my_like = false;
        if ($likeModel->exists()) {
            $likeModel->delete();

            UserAction::make('post.like')
                ->entity(new PostLike)
                ->user(auth()->user())
                ->execute('decrement');
        } else {
            $post->likes()->create([
                'user_id' => $user_id,
            ]);
            $my_like = true;

            UserAction::make('post.like')
                ->entity(new PostLike)
                ->user(auth()->user())
                ->execute();
        }

        return $my_like;
    }
}
