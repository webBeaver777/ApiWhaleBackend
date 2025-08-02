<?php

declare(strict_types=1);

namespace Modules\User\DTO;

interface IndexDTOInterface
{
    public function getPerPage(): ?int;

    public function getName(): ?string;
}
