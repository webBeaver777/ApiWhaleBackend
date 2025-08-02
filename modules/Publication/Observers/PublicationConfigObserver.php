<?php

namespace Modules\Publication\Observers;

use Illuminate\Support\Facades\Queue;
use Modules\Publication\Models\PublicationConfig;
use Modules\Publication\Queues\PublicationRatingQueue;

class PublicationConfigObserver
{
    /**
     * Handle the PublicationConfig "created" event.
     */
    public function created(PublicationConfig $model): void
    {
        $this->changeRating($model);
    }

    /**
     * Handle the PublicationConfig "updated" event.
     */
    public function updated(PublicationConfig $model): void
    {
        $this->changeRating($model);
    }

    private function changeRating(PublicationConfig $model): void
    {
        Queue::push(PublicationRatingQueue::class, [
            'publication' => $model->publication,
            'like_count' => $model->like_count,
            'comment_count' => $model->comment_count,
            'view_count' => $model->view_count,
        ]);
    }
}
