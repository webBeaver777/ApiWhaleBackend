<?php

namespace App\Support\UserAction\Actions;

class PublicationViewAction extends BaseAction
{
    public function handle(): void
    {
        if (! $this->user->is($this->entity->creator)) {
            $this->key('publications.active_views')->for($this->user);
            $this->key('publications.passive_views')->for($this->entity->creator);
        }
    }
}
