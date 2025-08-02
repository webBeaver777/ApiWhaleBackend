<?php

declare(strict_types=1);

namespace Modules\User\DTO;

class FilterDTO
{
    public function __construct(
        private readonly ?string $name = null,
        private readonly ?int $perPage = null,
    ) {}

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getPerPage(): ?int
    {
        return $this->perPage;
    }
}
