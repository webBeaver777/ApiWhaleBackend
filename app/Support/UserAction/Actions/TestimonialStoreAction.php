<?php

namespace App\Support\UserAction\Actions;

class TestimonialStoreAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('testimonials.active_testimonials')->for($this->entity->user);
    }
}
