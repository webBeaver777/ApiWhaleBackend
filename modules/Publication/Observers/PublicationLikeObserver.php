<?php

namespace Modules\Publication\Observers;

use Modules\Publication\Events\PublicationLikedEvent;
use Modules\Publication\Models\PublicationConfig;
use Modules\Publication\Models\PublicationLike;
use Modules\User\Http\Resources\UserResource;

class PublicationLikeObserver
{
    /**
     * Handle the PublicationLike "created" event.
     */
    public function created(PublicationLike $model): void
    {
        $config = $model->publication->config;

        if (empty($config)) {
            $model->publication->config()->create([
                'like_count' => 1,
            ]);
        } else {
            $config->increment('like_count');
        }

        event(new PublicationLikedEvent([
            'emit' => $model->user,
            'listeners' => [
                $model->publication->creator_id,
            ],
            'data' => [
                'publication_id' => $model->publication->id,
                'author' => UserResource::make($model->user),
                'like_count' => $model->publication->like_count,
                'my_like' => true,
            ],
        ]));
    }

    /**
     * Handle the PublicationLike "deleted" event.
     */
    public function deleted(PublicationLike $model): void
    {
        $config = $model->publication->config;

        if (empty($config)) {
            $model->publication->config()->create([
                'like_count' => 1,
            ]);
        } else {
            $config->decrement('like_count');
        }

        //        $publicationConfig = PublicationConfig::where('publication_id', $model->publication_id)->first();
        //
        //        if ($publicationConfig) {
        //            $publicationConfig->decrement('like_count');
        //        } else {
        //            $publicationConfig = PublicationConfig::create([
        //                'publication_id' => $model->publication_id,
        //                'like_count' => 0,
        //                'comment_count' => 0,
        //                'view_count' => 0,
        //            ]);
        //            $publicationConfig->save();
        //        }
    }
}
