<?php

namespace App\Support\Traits;

use App\Models\AdminList;
use Illuminate\Support\Facades\Cache;

trait UserTrait
{
    public function isEditor()
    {
        $is_editor = 0;

        $adminLists = Cache::remember('adminLists', 300, function () {
            return AdminList::all()->pluck('id');
        });

        if ($adminLists->contains($this->id)) {
            $is_editor = 1;
        }

        return $is_editor;
    }

    public function isPublic(): bool
    {
        return isset($this->settings->dashboards) ? true : false;
    }
}
