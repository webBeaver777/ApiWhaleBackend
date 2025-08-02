<?php

namespace Modules\Post\DTO;

use Modules\Post\Http\Requests\AnswerCommentRequest;

class UpdateAnswerCommentDTO
{
    private string $content;

    public function __construct(AnswerCommentRequest $request)
    {
        $this->content = $request->get('content');
    }

    public function getContent(): string
    {
        return $this->content;
    }
}
