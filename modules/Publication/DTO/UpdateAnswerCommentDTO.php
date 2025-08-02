<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\UpdateAnswerCommentRequest;

final class UpdateAnswerCommentDTO
{
    private string $content;

    public function __construct(UpdateAnswerCommentRequest $request)
    {
        $this->setContent($request->get('content'));
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function toArray(): array
    {
        return [
            'content' => $this->content,
        ];
    }
}
