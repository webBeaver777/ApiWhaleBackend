<?php

namespace Modules\Subscribe\Repositories;

interface SubscribeRepositoryInterface
{
    public function follow(int $user_id);

    public function block(int $user_id);

    public function unblock(int $user_id);

    public function unfollow(int $user_id);

    public function unlink(int $user_id);

    public function getList(string $relation, $user_id);

    public function getBlockers(string $relation);

    public function getCount(string $relation, $user_id);

    public function blockStatus(int $user_id);
}
