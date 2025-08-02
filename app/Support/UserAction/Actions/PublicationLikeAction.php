<?php

namespace App\Support\UserAction\Actions;

class PublicationLikeAction extends BaseAction
{
    public function handle(): void
    {
        if (! $this->user->is($this->entity->creator)) {
            $this->key('publications.active_likes')->for($this->user);
            $this->key('publications.passive_likes')->for($this->entity->creator);
        }
    }
}
