<?php

namespace App\Repositories;

use Modules\User\Models\User;

class UserActionsMongoRepository implements MongoRepositoryInterface
{
    public $client;

    private string $collection = 'actions';

    public function attachUser(User $user)
    {
        $userActionRepository = $this->client->collection($this->collection)
            ->where('user_id', $user->id);

        $userActionRepository->update([
            'account' => $user->account,
            'updated_at' => now()->toDateTimeString(),
        ], ['upsert' => true]);

        return $userActionRepository;
    }
}
