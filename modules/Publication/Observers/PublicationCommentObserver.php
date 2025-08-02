<?php

declare(strict_types=1);

namespace Modules\Publication\Observers;

use App\Facades\UserAction;
use Modules\Publication\Events\CommentCreatedEvent;
use Modules\Publication\Models\PublicationComment;
use Modules\User\Http\Resources\UserResource;

class PublicationCommentObserver
{
    public function created(PublicationComment $model): void
    {
        $config = $model->publication->config;

        if (empty($config)) {
            $model->publication->config()->create([
                'comment_count' => 1,
            ]);
        } else {
            $config->increment('comment_count');
        }

        if ($model->user_id !== $model->publication->creator_id) {
            event(new CommentCreatedEvent([
                'emit' => $model->user,
                'listeners' => [
                    $model->publication->creator_id,
                ],
                'data' => [
                    'id' => $model->id,
                    'publication_id' => $model->publication_id,
                    'author' => UserResource::make($model->user),
                    'content' => $model->content,
                    'created_at' => $model->created_at,
                ],
            ]));
        }

        UserAction::make('publication.comment')
            ->entity($model)
            ->execute();
    }

    /**
     * Handle the PublicationComment "deleted" event.
     */
    public function deleted(PublicationComment $model): void
    {
        $config = $model->publication->config;

        if (empty($config)) {
            $model->publication->config()->create([
                'comment_count' => 1,
            ]);
        } else {
            $config->decrement('comment_count');
        }
    }
}
