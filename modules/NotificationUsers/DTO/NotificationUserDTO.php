<?php

namespace Modules\NotificationUsers\DTO;

use Modules\NotificationUsers\Http\Requests\SaveNotificationListRequest;

final class NotificationUserDTO
{
    private int $user_id;

    private int $notification_id;

    private ?int $notification_user_id;

    private string $provider;

    private bool $active;

    public function __construct(SaveNotificationListRequest $request)
    {
        $this->setUserId(auth()->id());
        $this->setNotificationId($request->get('notification_id'));
        $this->setProvider($request->get('provider'));
        $this->setActive($request->get('active'));
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function setUserId(int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function getNotificationId(): int
    {
        return $this->notification_id;
    }

    public function setNotificationId(int $notification_id): void
    {
        $this->notification_id = $notification_id;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function setProvider(string $provider): void
    {
        $this->provider = $provider;
    }

    public function getActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }
}
