<?php

namespace Modules\Post\Observers;

use App\Facades\UserAction;
use Modules\Post\Models\PostComment;

class PostCommentObserver
{
    public function created(PostComment $postComment): void
    {
        UserAction::make('post.comment')
            ->entity($postComment)
            ->execute();
    }
}
