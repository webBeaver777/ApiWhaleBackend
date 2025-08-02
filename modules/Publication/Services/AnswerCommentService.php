<?php

declare(strict_types=1);

namespace Modules\Publication\Services;

use Modules\Publication\DTO\CreateAnswerCommentDTO;
use Modules\Publication\DTO\UpdateAnswerCommentDTO;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Repositories\AnswerCommentRepository;

class AnswerCommentService
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly AnswerCommentRepository $answerCommentRepository,
    ) {}

    public function create(CreateAnswerCommentDTO $dto): AnswerComment
    {
        return $this->answerCommentRepository->create($dto);
    }

    public function update(AnswerComment $answerComment, UpdateAnswerCommentDTO $dto): AnswerComment
    {
        return $this->answerCommentRepository->update($answerComment, $dto);
    }

    public function delete(AnswerComment $answerComment): ?bool
    {
        return $this->answerCommentRepository->delete($answerComment);
    }
}
