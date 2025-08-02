<?php

namespace App\Support\ApiRequest\Traits;

trait ValidationData
{
    public function validationData(): array
    {
        return array_merge($this->all(), $this->route()->parameters());
    }
}
