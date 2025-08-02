<?php

declare(strict_types=1);

namespace Modules\Publication\Services;

use App\Facades\UserAction;
use Modules\Publication\DTO\StoreDTO;
use Modules\Publication\DTO\UpdateDTO;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationLike;

class PublicationService
{
    public function store(StoreDTO $storeDTO): Publication
    {
        $publication = Publication::store($storeDTO);
        $publication->save();

        return $publication;
    }

    public function update(Publication $publication, UpdateDTO $updateDTO): Publication
    {
        $publication->content = $updateDTO->getContent();

        if ($updateDTO->getImageId()) {
            $publication->image_id = $updateDTO->getImageId();
        }

        $publication->save();

        return $publication;
    }

    public function manageLikes(Publication $publication): array
    {
        $user_id = auth()->id();

        $likeModel = $publication->likes()->where([
            'user_id' => $user_id,
        ])->first();

        $my_like = false;

        $action = UserAction::make('publication.like')
            ->user(auth()->user())
            ->entity($publication);

        if ($likeModel instanceof PublicationLike) {

            $likeModel->delete();

            $publication->like_count -= 1;

            $action->execute('decrement');

        } else {

            $publication->likes()->create([
                'user_id' => $user_id,
            ]);

            $my_like = true;

            $publication->like_count += 1;

            $action->execute('increment');
        }

        $publication->save();

        return [
            'count' => $publication->like_count,
            'my_like' => $my_like,
        ];
    }
}
