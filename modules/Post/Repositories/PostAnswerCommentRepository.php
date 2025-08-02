<?php

declare(strict_types=1);

namespace Modules\Post\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Modules\Post\DTO\CreateAnswerCommentDTO;
use Modules\Post\DTO\UpdateAnswerCommentDTO;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;

class PostAnswerCommentRepository
{
    public function list(PostComment $comment, int $limit): LengthAwarePaginator
    {
        $answers = $comment->answers()->take(2)->pluck('id');

        return $comment->answers()
            ->whereNotIn('id', $answers->toArray())
            ->paginate($limit);
    }

    public function create(PostComment $comment, CreateAnswerCommentDTO $dto): Model
    {
        return $comment->answers()->create($dto->toArray());
    }

    public function update(PostAnswerComment $answerComment, UpdateAnswerCommentDTO $answerCommentDTO): PostAnswerComment
    {
        $answerComment->content = $answerCommentDTO->getContent();

        $answerComment->save();

        return $answerComment;
    }

    public function delete(PostAnswerComment $answerComment): ?bool
    {
        return $answerComment->delete();
    }
}
