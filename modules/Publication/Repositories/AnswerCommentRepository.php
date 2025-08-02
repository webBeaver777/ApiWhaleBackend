<?php

declare(strict_types=1);

namespace Modules\Publication\Repositories;

use Modules\Publication\DTO\CreateAnswerCommentDTO;
use Modules\Publication\DTO\UpdateAnswerCommentDTO;
use Modules\Publication\Models\AnswerComment;

class AnswerCommentRepository
{
    public function list(int $commentId, int $limit): mixed
    {
        $answerIds = AnswerComment::where('publication_comment_id', $commentId)->orderBy('created_at', 'desc')->take(2)->pluck('id');

        return AnswerComment::where('publication_comment_id', $commentId)
            ->whereNotIn('id', $answerIds)
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    public function create(CreateAnswerCommentDTO $dto): AnswerComment
    {
        return AnswerComment::store($dto);
    }

    public function update(AnswerComment $answerComment, UpdateAnswerCommentDTO $dto): AnswerComment
    {
        $answerComment->update($dto->toArray());

        return $answerComment;
    }

    public function delete(AnswerComment $answerComment): ?bool
    {
        return $answerComment->delete();
    }
}
