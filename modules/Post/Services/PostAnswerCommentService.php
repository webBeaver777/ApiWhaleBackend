<?php

declare(strict_types=1);

namespace Modules\Post\Services;

use Illuminate\Database\Eloquent\Model;
use Modules\Post\DTO\CreateAnswerCommentDTO;
use Modules\Post\DTO\UpdateAnswerCommentDTO;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;
use Modules\Post\Repositories\PostAnswerCommentRepository;

class PostAnswerCommentService
{
    public function __construct(
        private readonly PostAnswerCommentRepository $repository
    ) {}

    public function create(PostComment $postComment, CreateAnswerCommentDTO $answerCommentDTO): Model
    {
        return $this->repository->create($postComment, $answerCommentDTO);
    }

    public function update(PostAnswerComment $answerComment, UpdateAnswerCommentDTO $answerCommentDTO): PostAnswerComment
    {
        return $this->repository->update($answerComment, $answerCommentDTO);
    }

    public function delete(PostAnswerComment $answerComment): ?bool
    {
        return $this->repository->delete($answerComment);
    }
}
