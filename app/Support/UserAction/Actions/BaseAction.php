<?php

namespace App\Support\UserAction\Actions;

use App\Support\UserAction\UserActionQueue;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Modules\User\Models\User;

class BaseAction
{
    private $key;

    public function __construct(
        public $user,
        public $entity,
        public $direction,
    ) {}

    public function __invoke()
    {
        $this->handle();
    }

    protected function key(string $key)
    {
        $this->key = $key;

        return $this;
    }

    /**
     * @throws ValidationException
     */
    protected function for(User $user)
    {
        Queue::push(UserActionQueue::class, [
            'key' => $this->key,
            'user' => $user,
            'direction' => $this->direction,
        ]);
    }
}
