<?php

namespace Modules\Publication\DTO;

use Modules\Publication\Http\Requests\CreatePublicationRequest;

class StoreDTO
{
    private ?string $content = null;

    private ?int $image_id = null;

    private int $creator_id;

    public function __construct(CreatePublicationRequest $request)
    {
        if ($request->has('content')) {
            $this->setContent($request->get('content'));
        }

        $this->setCreatorId(auth()->id());
    }

    public function setImageId(?int $image_id): void
    {
        $this->image_id = $image_id;
    }

    public function getImageId(): ?int
    {
        return $this->image_id;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getCreatorId(): int
    {
        return $this->creator_id;
    }

    public function setCreatorId(int $creator_id): void
    {
        $this->creator_id = $creator_id;
    }
}
