<?php

namespace Modules\Post\Observers;

use App\Facades\UserAction;
use Modules\Post\Models\PostAnswerComment;

class PostAnswerCommentObserver
{
    public function creating(PostAnswerComment $model): void
    {
        $model->post()->associate($model->comment->post);
    }

    public function created(PostAnswerComment $model): void
    {
        UserAction::make('post.comment_answer')
            ->entity($model)
            ->execute();
    }
}
