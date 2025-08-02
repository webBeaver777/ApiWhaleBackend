<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\PostCommentRequest;

final class CreateCommentDTO
{
    private string $content;

    private int $user_id;

    public function __construct(PostCommentRequest $request)
    {
        $this->setContent($request->get('content'));
        $this->setUserId(auth()->id());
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
        ];
    }
}
