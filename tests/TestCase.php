<?php

namespace Tests;

use Exception;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = DB::connection('mongodb');
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->client->collection('actions')->delete();
        $this->client->collection('levels')->delete();
    }

    protected function migrateFreshUsing()
    {
        return [
            '--path' => 'tests/migrations',
        ];
    }

    protected function authUserId(int $user_id)
    {
        $user = User::find($user_id);

        if (! $user instanceof User) {
            throw new Exception('undefined user_id: '.$user_id);
        }

        return $this->withToken($user->remember_token);
    }

    public function getUserActions(int $user_id): ?array
    {
        return $this->client->collection('actions')
            ->where('user_id', $user_id)
            ->first();
    }

    public function getUserLevels($user_id): ?array
    {
        return $this->client->collection('levels')
            ->where('user_id', $user_id)
            ->first();
    }

    /**
     * @throws \JsonException
     */
    public function getId($response)
    {
        return json_decode($response->getContent(), false, 512, JSON_THROW_ON_ERROR)?->data->id;
    }
}
