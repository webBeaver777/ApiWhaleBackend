<?php

namespace Modules\NotificationUsers\Services;

use Modules\NotificationUsers\DTO\NotificationUserDTO;
use Modules\NotificationUsers\Models\NotificationUser;
use Modules\User\Models\User;

class NotificationUserService
{
    public function getList(int $user_id): array
    {
        $blockedList = NotificationUser::query()
            ->whereUserId($user_id)
            ->pluck('blocked', 'provider');

        $config = config('notification.list');
        $groupedNotifications = array_combine(['app', 'mail'], [

            collect($config)->map(function ($item) use ($blockedList) {
                return $this->getItem('app', $item, $blockedList);
            })->where('is_work', true)->groupBy('type'),

            collect($config)->map(function ($item) use ($blockedList) {
                return $this->getItem('mail', $item, $blockedList);
            })->where('is_work', true)->groupBy('type'),

        ]);

        $jsonArray = [];
        foreach ($groupedNotifications as $provider => $types) {
            $typeArray = [];
            foreach ($types as $type => $items) {
                $typeArray[] = [
                    'type' => $type,
                    'items' => $items,
                ];
            }
            $jsonArray[] = [
                'provider' => $provider,
                'types' => $typeArray,
            ];
        }

        return $jsonArray;
    }

    public function upsert(NotificationUserDTO $notificationUserDTO): NotificationUser
    {
        $notificationUser = NotificationUser::where('user_id', auth()->id())
            ->where('provider', $notificationUserDTO->getProvider())
            ->first();

        if ($notificationUser) {
            $blocked = $notificationUser->blocked ?? [];

            if ($notificationUserDTO->getActive()) {
                $blocked = array_diff($blocked, [$notificationUserDTO->getNotificationId()]);
            } else {
                if (! in_array($notificationUserDTO->getNotificationId(), $blocked)) {
                    $blocked[] = $notificationUserDTO->getNotificationId();
                }
            }

            $notificationUser->blocked = array_values($blocked); // Assign the updated array
            $notificationUser->save();

            return $notificationUser;
        }
        $notificationUser = NotificationUser::store($notificationUserDTO);
        $notificationUser->save();

        return $notificationUser;
    }

    public function unsubscribe(string $mail): bool
    {
        $user = User::where('email', $mail)->first();

        if (empty($user)) {
            return false;
        }

        if (! $user->is(auth()->user())) {
            return false;
        }

        $user->update([
            'update_email' => 0,
        ]);

        return true;
    }

    private function getItem($provider, $item, $blockedList)
    {
        $blocked = $blockedList->get($provider) ?? [];

        return [
            'notification_id' => $item['id'],
            'type' => $item['type'],
            'title' => $item['title'],
            'is_work' => $item['is_work'],
            'active' => ! in_array($item['id'], $blocked, true),
        ];
    }
}
