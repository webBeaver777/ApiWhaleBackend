<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\User\DTO\FilterDTO;
use Modules\User\DTO\IndexDTOInterface;
use Modules\User\Models\User;

class UserRepository
{
    public function getQuery(): Builder
    {
        return User::query();
    }

    public function getByFilters(IndexDTOInterface $dto): LengthAwarePaginator
    {
        $filterDTO = new FilterDTO(
            name: $dto->getName(),
            perPage: $dto->getPerPage()
        );

        $query = $this->getQuery();

        if ($filterDTO->getName()) {
            $query->where('name', $filterDTO->getName())->orWhere('accountId', $filterDTO);
        }

        return $query->paginate($filterDTO->getPerPage());
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->getQuery()->paginate(15);
    }

    public function getByAccountId(string $accountId): ?User
    {
        $user = $this->getQuery()->where('account', $accountId)->first();

        /** @var User $user */
        return $user;
    }

    public function getByAccountIds(array $accountIds): Collection
    {
        return $this->getQuery()->whereIn('account', $accountIds)->get();
    }

    public function getById(int $user_id): ?User
    {
        return $this->getQuery()->find($user_id);
    }

    public function exists(array $user_ids): Collection
    {
        return $this->getQuery()->find($user_ids);
    }
}
