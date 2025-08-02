<?php

namespace Modules\Subscribe\Repositories;

use App\Repositories\MongoRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Modules\User\Models\User;
use MongoDB\Laravel\Query\Builder;

class SubscribeMongoRepository implements MongoRepositoryInterface
{
    public $client;

    private $user;

    private string $collection = 'users';

    public function follow(int $user_id)
    {
        $this->userValidation($user_id);

        $userA = auth()->id();
        $userB = $this->user->id;

        $this->create(auth()->user())->push('followers', $userB, true);

        return $this->create($this->user)->push('following', $userA, true);
    }

    public function block(int $user_id)
    {
        $this->userValidation($user_id);

        $userB = $this->user->id;
        $userA = auth()->id();

        $this->create(auth()->user())->push('blockers', $userB, true);

        return $this->create($this->user)->push('blocking', $userA, true);
    }

    /**
     * @throws ValidationException
     */
    public function unblock(int $user_id): bool
    {
        $this->userValidation($user_id);

        $userA = auth()->id();
        $userB = $this->user->id;

        $this->client->collection($this->collection)
            ->where('id', $userA)
            ->pull('blockers', $userB);

        $this->client->collection($this->collection)
            ->where('id', $userB)
            ->pull('blocking', $userA);

        return true;
    }

    public function unfollow(int $user_id)
    {
        $this->userValidation($user_id);

        $userA = auth()->id();
        $userB = $this->user->id;

        $this->client->collection($this->collection)
            ->where('id', $userA)
            ->pull('followers', $userB);

        $this->client->collection($this->collection)
            ->where('id', $userB)
            ->pull('following', $userA);

        return true;
    }

    public function unlink(int $user_id)
    {
        $this->userValidation($user_id);

        $userA = auth()->id();
        $userB = $this->user->id;

        $this->client->collection($this->collection)
            ->where('id', $userA)
            ->pull('following', $userB);

        $this->client->collection($this->collection)
            ->where('id', $userB)
            ->pull('followers', $userA);

        return true;
    }

    public function getList(string $relation, $user_id)
    {
        $url = $this->getUrl();

        return $this->client->collection($this->collection)
            ->where($relation, $user_id ?? auth()->id())
            ->get([
                'id',
                'name',
                'account',
                'avatar',
                'nickname',
            ])->map(function ($item) use ($url) {

                // re-define avatar
                $item['avatar'] = isset($item['avatar'])
                    ? sprintf('%s/%s', $url, $item['avatar'])
                    : "$url/images/avatar.jpg";

                return collect($item)->forget([
                    '_id', // native _id from mongo
                ]);
            });
    }

    public function getBlockers(string $relation)
    {
        return $this->client->collection($this->collection)
            ->where('id', auth()->id())->first();
    }

    public function getCount(string $relation, $user_id): int
    {
        return $this->client->collection($this->collection)
            ->where($relation, $user_id ?? auth()->id())
            ->count();
    }

    public function create(object $user)
    {
        $obj = $this->client->collection($this->collection)
            ->where('id', $user->id);

        $obj->update([
            'account' => $user->account,
            'name' => $user->name,
            'avatar' => $user->avatar_path,
            'nickname' => $user->nickname,
        ], ['upsert' => true]);

        return $obj;
    }

    public function blockStatus(int $user_id)
    {
        $obj = $this->client->collection($this->collection)
            ->where('id', auth()->id())->first();
        if (isset($obj['blockers']) && in_array($user_id, $obj['blockers'])) {
            return [
                'blocked' => true,
                'from' => auth()->id(),
                'to' => $user_id,
            ];
        } elseif (isset($obj['blocking']) && in_array($user_id, $obj['blocking'])) {
            return [
                'blocked' => true,
                'to' => auth()->id(),
                'from' => $user_id,
            ];
        }

        return [
            'blocked' => false,
        ];
    }

    /**
     * @throws ValidationException
     */
    private function userValidation(int $user_id)
    {
        $message = [
            'user_id' => 'user_id is incorrect',
        ];

        if (auth()->id() === $user_id) {
            throw ValidationException::withMessages($message);
        }

        $this->user = User::find($user_id);

        if (empty($this->user)) {
            throw ValidationException::withMessages($message);
        }
    }

    public function query()
    {
        return $this->client->collection($this->collection);
    }

    public function getTotal()
    {
        return $this->client->collection($this->collection)->count();
    }

    public function getChunked($page, $limit): Builder
    {
        return $this->client->collection($this->collection)
            ->skip(($page - 1) * $limit)
            ->take($limit);
    }

    private function getUrl(): string
    {
        return config(sprintf('filesystems.disks.%s.url', env('FILES_PROVIDER', 'do')));
    }
}
