<?php

namespace App\Support\UserAction;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserActionManager
{
    private $user;

    private $entity;

    private $config;

    public function __construct()
    {
        $this->config = config('user-actions');
    }

    public function make(string $action)
    {
        $this->action = $action;

        return $this;
    }

    public function user($user)
    {
        $this->user = $user;

        return $this;
    }

    public function entity($entity)
    {
        $this->entity = $entity;

        return $this;
    }

    private function validate(): void
    {
        if (
            empty($this->config[$this->action])
        ) {
            throw ValidationException::withMessages([
                'message' => "UserAction: config for `{$this->action}` not found!",
            ]);
        }

        $config = $this->config[$this->action];

        if (isset($config['user']) && ! $this->user instanceof $config['user']) {
            throw ValidationException::withMessages([
                'message' => 'UserAction: User required!',
            ]);
        }

        if (isset($config['entity']) && ! $this->entity instanceof $config['entity']) {
            throw ValidationException::withMessages([
                'message' => 'UserAction: entity '.get_class($this->entity)." not allowed for `{$this->action}`!",
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    public function execute(string $direction = 'increment'): void
    {
        $this->validate();

        $class = Str::ucfirst(Str::camel(str_replace('.', ' ', $this->action)));

        $classPath = [
            'App',
            'Support',
            'UserAction',
            'Actions',
        ];

        $class = implode('\\', $classPath).'\\'.$class.'Action';

        if (class_exists($class)) {
            call_user_func(new $class(
                $this->user,
                $this->entity,
                $direction
            ));
        } else {
            throw new \Exception("UserAction: Class `{$class}` not found!");
        }
    }

    public function get()
    {
        return (new GetUserActions($this->user))->get();
    }
}
