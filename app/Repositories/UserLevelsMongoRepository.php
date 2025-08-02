<?php

namespace App\Repositories;

class UserLevelsMongoRepository implements MongoRepositoryInterface
{
    public $client;

    private string $collection = 'levels';

    public function updateLevel($user, $key, $level)
    {
        $userLevelRepository = $this->client->collection($this->collection)
            ->where('user_id', $user->id);

        $userLevelRepository->update([
            'account' => $user->account,
            'updated_at' => now()->toDateTimeString(),
            $key => $level,
        ], ['upsert' => true]);

        return $userLevelRepository;
    }
}
