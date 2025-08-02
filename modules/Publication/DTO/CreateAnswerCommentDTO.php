<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\CreateAnswerCommentRequest;

final class CreateAnswerCommentDTO
{
    private string $content;

    private int $user_id;

    private int $publication_comment_id;

    public function __construct(CreateAnswerCommentRequest $request)
    {
        $this->setContent($request->get('content'));
        $this->setPublicationCommentId($request->get('publication_comment_id'));
        $this->setUserId(auth()->id());
    }

    public function getPublicationCommentId(): int
    {
        return $this->publication_comment_id;
    }

    public function setPublicationCommentId(int $publication_comment_id): void
    {
        $this->publication_comment_id = $publication_comment_id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function setUserId(int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function toArray(): array
    {
        return [
            'content' => $this->content,
            'user_id' => $this->user_id,
            'publication_comment_id' => $this->publication_comment_id,
        ];
    }
}
