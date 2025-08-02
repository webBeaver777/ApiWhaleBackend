<?php

namespace Modules\Post\DTO;

use Modules\Post\Http\Requests\AnswerCommentRequest;

class CreateAnswerCommentDTO
{
    private string $content;

    private int $user_id;

    public function __construct(AnswerCommentRequest $request)
    {
        $this->content = $request->get('content');
        $this->user_id = auth()->id();
    }

    public function getBody(): string
    {
        return $this->content;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function toArray(): array
    {
        return [
            'content' => $this->content,
            'user_id' => $this->user_id,
        ];
    }
}
