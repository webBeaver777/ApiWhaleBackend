<?php

namespace Modules\Subscribe\Services;

use App\Facades\UserAction;
use App\Repositories\MongoRepositoryInterface;
use Modules\Subscribe\Events\BlockedEvent;
use Modules\Subscribe\Events\FollowedEvent;
use Modules\Subscribe\Events\UnblockedEvent;
use Modules\Subscribe\Events\UnfollowedEvent;
use Modules\Subscribe\Events\UnlinkEvent;
use Modules\User\Models\User;

class SubscribeService
{
    public function __construct(
        private readonly MongoRepositoryInterface $repository
    ) {}

    public function follow(int $user_id): bool
    {
        if ($this->repository->subscribe->follow($user_id)) {
            // follow action
            UserAction::make('subscribe.follow')
                ->user(auth()->user())
                ->entity(User::find($user_id))
                ->execute();

            event(new FollowedEvent([
                'emit' => auth()->user(),
                'listeners' => [
                    $user_id,
                ],
            ]));
        }

        return true;
    }

    public function block(int $user_id): bool
    {
        if ($this->repository->subscribe->block($user_id)) {
            event(new BlockedEvent([
                'emit' => auth()->user(),
                'listeners' => [
                    $user_id,
                    auth()->id(),
                ],
                'data' => [
                    'blocked_from' => auth()->id(),
                    'blocked_to' => $user_id,
                ],
            ]));
        }

        return true;
    }

    public function unBlock(int $user_id): bool
    {
        if ($this->repository->subscribe->unblock($user_id)) {
            event(new UnblockedEvent([
                'emit' => auth()->user(),
                'listeners' => [
                    $user_id,
                    auth()->id(),
                ],
                'data' => [
                    'to' => $user_id,
                    'from' => auth()->id(),
                ],
            ]));
        }

        return true;
    }

    public function unfollow($user_id)
    {
        if ($this->repository->subscribe->unfollow($user_id)) {

            UserAction::make('subscribe.follow')
                ->user(auth()->user())
                ->entity(User::find($user_id))
                ->execute('decrement');

            event(new UnfollowedEvent([
                'emit' => auth()->user(),
                'listeners' => [
                    $user_id,
                ],
            ]));
        }

        return true;
    }

    public function unlink($user_id)
    {
        if ($this->repository->subscribe->unlink($user_id)) {
            event(new UnlinkEvent([
                'emit' => auth()->user(),
                'listeners' => [
                    $user_id,
                ],
            ]));
        }

        return true;
    }

    public function followingList($user_id = null)
    {
        return $this->repository->subscribe->getList('following', $user_id);
    }

    public function followersList($user_id = null)
    {
        return $this->repository->subscribe->getList('followers', $user_id);
    }

    public function blockersList($user_id = null)
    {
        return $this->repository->subscribe->getList('blockers', $user_id);
    }

    public function getBlockers()
    {
        return $this->repository->subscribe->getBlockers('blockers');
    }

    public function blockStatus($user_id)
    {
        return $this->repository->subscribe->blockStatus($user_id);
    }

    public function blockingList($user_id = null)
    {
        return $this->repository->subscribe->getList('blocking', $user_id);
    }

    public function followingCount($user_id = null)
    {
        return $this->repository->subscribe->getCount('following', $user_id);
    }

    public function blockCount($user_id = null)
    {
        return $this->repository->subscribe->getCount('blacklist', $user_id);
    }

    public function followersCount($user_id = null)
    {
        return $this->repository->subscribe->getCount('followers', $user_id);
    }
}
