<?php

declare(strict_types=1);

namespace Modules\Publication\Services;

use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Repositories\CommentRepository;

class CommentService
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly CommentRepository $comments,
    ) {}

    public function list(Publication $publication, int $limit)
    {
        return $this->comments->list($publication, $limit);
    }

    public function create(Publication $publication, $dto)
    {
        return $this->comments->create($publication, $dto);
    }

    public function update(PublicationComment $comment, $dto)
    {
        return $this->comments->update($comment, $dto);
    }

    public function delete(PublicationComment $comment)
    {
        return $this->comments->delete($comment);
    }
}
