<?php

namespace Modules\ChangeWallet\DTO;

use Modules\ChangeWallet\Http\Requests\UpdateInnerBalanceRequests;

final class UpdateInnerBalanceDTO
{
    private ?string $hash;

    private bool $blocked;

    private int $user_id;

    public function __construct(UpdateInnerBalanceRequests $request)
    {
        $this->setHash($request->get('hash'));
        $this->setBlocked($request->get('blocked'));
        $this->setUserId();
    }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function setHash(?string $hash): void
    {
        $this->hash = $hash;
    }

    public function getBlocked(): bool
    {
        return $this->blocked;
    }

    public function setBlocked(bool $blocked): void
    {
        $this->blocked = $blocked;
    }

    public function setUserId(): void
    {
        $this->user_id = auth()->id();
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function toArray(): array
    {
        return [
            'hash' => $this->hash,
            'blocked' => $this->blocked,
            'user_id' => $this->user_id,
        ];
    }
}
