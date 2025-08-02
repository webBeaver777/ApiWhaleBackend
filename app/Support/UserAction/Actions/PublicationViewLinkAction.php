<?php

namespace App\Support\UserAction\Actions;

class PublicationViewLinkAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('publications.passive_view_links')->for($this->entity->creator);
    }
}
