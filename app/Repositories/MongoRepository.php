<?php

namespace App\Repositories;

use Modules\Subscribe\Repositories\SubscribeMongoRepository;
use MongoDB\Laravel\Connection;

class MongoRepository implements MongoRepositoryInterface
{
    public function __construct(
        protected Connection $client
    ) {}

    /**
     * @throws \Exception
     */
    public function __get(string $name): MongoRepositoryInterface
    {
        $model = match ($name) {
            'subscribe' => new SubscribeMongoRepository,
            'user_actions' => new UserActionsMongoRepository,
            'user_levels' => new UserLevelsMongoRepository,
            default => throw new \Exception("`{$name}` is not exists Mongo repository"),
        };

        $model->client = $this->client;

        return $model;
    }
}
