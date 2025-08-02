<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\PostCommentRequest;

final class UpdateCommentDTO
{
    private string $content;

    public function __construct(PostCommentRequest $request)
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
