<?php

namespace Modules\Footer\Services;

use Illuminate\Support\Collection;
use Modules\Footer\Models\Footer;

class FooterService
{
    public function index(): Collection
    {
        return Footer::all();
    }
}
