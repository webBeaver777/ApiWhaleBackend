<?php

declare(strict_types=1);

namespace Modules\Publication\Observers;

use App\Facades\UserAction;
use Modules\Publication\Events\AnswerCreatedEvent;
use Modules\Publication\Models\AnswerComment;
use Modules\User\Http\Resources\UserResource;

class AnswerCommentObserver
{
    public function created(AnswerComment $model): void
    {
        if ($model->publicationComment->user_id !== $model->user_id) {
            event(new AnswerCreatedEvent([
                'emit' => $model->user,
                'listeners' => [
                    $model->publicationComment->user_id,
                ],
                'data' => [
                    'id' => $model->id,
                    'publication_comment_id' => $model->publication_comment_id,
                    'author' => UserResource::make($model->user),
                    'content' => $model->content,
                    'created_at' => $model->created_at,
                ],
            ]));
        }

        UserAction::make('publication.comment_answer')
            ->entity($model)
            ->execute();
    }

    public function creating(AnswerComment $answerComment)
    {
        $answerComment->publication()->associate($answerComment->publicationComment->publication);
    }
}
