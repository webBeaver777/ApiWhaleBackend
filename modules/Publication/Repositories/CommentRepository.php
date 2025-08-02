<?php

declare(strict_types=1);

namespace Modules\Publication\Repositories;

use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;

class CommentRepository
{
    public function list(Publication $publication, int $limit)
    {
        return $publication->comments()
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public function create(Publication $publication, $dto)
    {
        return $publication->comments()->create($dto->toArray());
    }

    public function update(PublicationComment $comment, $dto)
    {
        $comment->update($dto->toArray());

        return $comment;
    }

    public function delete(PublicationComment $comment)
    {
        return $comment->delete();
    }
}
