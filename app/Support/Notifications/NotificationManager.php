<?php

namespace App\Support\Notifications;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class NotificationManager
{
    private Collection $users;

    private array $providers = [
        'app',
        'mail',
    ];

    private array $data;

    public function to(Collection $users): static
    {
        $this->users = $users;

        return $this;
    }

    public function via(array $providers): static
    {
        $this->providers = $providers;

        return $this;
    }

    public function withData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function send(string $alias): void
    {
        $notificationConfig = collect(config('notification.list'))
            ->filter(fn ($item) => in_array($alias, $item['alias']))
            ->first();

        if (empty($notificationConfig)) {
            return;
        }

        foreach ($this->providers as $provider) {
            $class = Str::ucfirst(Str::camel($provider));

            $classPath = [
                'App',
                'Support',
                'Notifications',
                'Providers',
            ];

            $class = implode('\\', $classPath).'\\'.$class.'Provider';

            if (class_exists($class)) {
                foreach ($this->users as $user) {
                    call_user_func(new $class($alias, $provider, $notificationConfig, $user, $this->data));
                }
            }
        }
    }
}
