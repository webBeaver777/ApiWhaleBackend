<?php

namespace Modules\Subscribe\Repositories;

use Laudis\Neo4j\Basic\Session;

class SubscribeNeo4jRepository implements SubscribeRepositoryInterface
{
    public function __construct(
        private Session $session
    ) {}

    public function follow(int $user_id)
    {
        $userA = auth()->id();
        $userB = $user_id;

        $this->session->run(<<<'CYPHER'
        MATCH (a:User {id: $userA}), (b:User {id: $userB})
        MERGE (a) - [:following] -> (b)
        MERGE (b) - [:followers] -> (a)
        CYPHER, ['userA' => $userA, 'userB' => $userB]);

        return $userA.' -- follow -> '.$userB;
    }

    public function unfollow(int $user_id)
    {
        $userA = auth()->id();
        $userB = $user_id;

        $this->session->run(<<<'CYPHER'
        MATCH (a:User {id: $userA}) - [f:following] -> (b:User {id: $userB})
        DELETE f
        CYPHER, ['userA' => $userA, 'userB' => $userB]);

        $this->session->run(<<<'CYPHER'
        MATCH (b:User {id: $userB}) - [f:followers] -> (a:User {id: $userA})
        DELETE f
        CYPHER, ['userA' => $userA, 'userB' => $userB]);

        return auth()->id().' -- unfollow -> '.$user_id;
    }

    public function unlink(int $user_id) {}

    public function getList(string $relation, $user_id)
    {
        $user_id = auth()->id();

        $result = $this->session->run(<<<'CYPHER'
        MATCH (u:User {id: $id}) - [r] -> (user:User)
        WHERE type(r) = $relation
        RETURN  collect({
            id: user.id,
            name: user.name,
            account: user.account
        }) AS list, count(user.id) AS count
        CYPHER, [
            'id' => $user_id,
            'relation' => $relation,
        ])->first();

        $data = $result->get('list');

        if (! $result->get('list')->count()) {
            $data = [];
        }

        return $data;
    }

    public function getCount(string $relation, $user_id): int
    {
        $user_id = auth()->id();

        $result = $this->session->run(<<<'CYPHER'
        MATCH (u:User {id: $id}) - [r] -> (user:User)
        WHERE type(r) = $relation
        RETURN count(user.id) AS count
        CYPHER, [
            'id' => $user_id,
            'relation' => $relation,
        ])->first();

        return $result->get('count');
    }

    public function create(object $user)
    {
        $this->session->run(<<<'CYPHER'
        MERGE (u:User {
            id: $id,
            account: $account,
            name: $name
        })
        CYPHER, [
            'id' => $user->id,
            'name' => $user->name,
            'account' => $user->account,
        ]);
    }

    public function block(int $user_id)
    {
        // TODO: Implement block() method.
    }

    public function unblock(int $user_id)
    {
        // TODO: Implement unblock() method.
    }

    public function getBlockers(string $relation)
    {
        // TODO: Implement getBlockers() method.
    }

    public function blockStatus(int $user_id)
    {
        // TODO: Implement blockStatus() method.
    }
}
