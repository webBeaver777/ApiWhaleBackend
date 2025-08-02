<?php

namespace Modules\Publication\Queues;

use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationDiscoverConfig;

class PublicationRatingQueue
{
    public function fire($job, $data)
    {
        $publication = Publication::find($data['publication']['id']);

        if ($publication instanceof Publication) {
            $dataObj = PublicationDiscoverConfig::getData();

            $ratingLike = $dataObj->get('like') ?? 0;
            $ratingComment = $dataObj->get('comment') ?? 0;
            $ratingView = $dataObj->get('view') ?? 0;

            $publication->rating =
                $data['like_count'] * $ratingLike +
                $data['comment_count'] * $ratingComment +
                $data['view_count'] * $ratingView;

            $publication->save();
        }

        $job->delete();
    }
}
