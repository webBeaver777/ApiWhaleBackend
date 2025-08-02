<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\UpdatePublicationRequest;

class UpdateDTO
{
    private ?string $content = null;

    private ?int $image_id = null;

    public function __construct(UpdatePublicationRequest $request)
    {
        $this->setContent($request->get('content'));
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): void
    {
        $this->content = $content;
    }

    public function setImageId(?int $image_id): void
    {
        $this->image_id = $image_id;
    }

    public function getImageId(): ?int
    {
        return $this->image_id;
    }
}
