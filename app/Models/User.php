<?php

namespace App\Models;

use App\Support\Traits\UserTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Modules\Ticket\Models\Ticket;
use Modules\User\Database\Factories\UserFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, UserTrait;

    protected $fillable = [
        'name',
        'email',
        'password',
        'account',
        'classic',
        'avatar',
        'parent',
        'remember_token',
        'social_links',
        'bio',
        'nickname',
        'update_email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'social_links' => 'array',
    ];

    public function level($level = 0)
    {
        if ($this->id == 1) {
            return $level;
        }

        $user = self::where('parent', $this->parent)->first();

        if ($user) {
            $this->level($level++);
        }
    }

    public function users()
    {
        return $this->hasMany(User::class, 'parent', 'account');
    }

    public function childrenUsers()
    {
        return $this->users();
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getMyFollowers()
    {
        return self::whereParent($this->account)->get();
    }

    public function countOfChildren(Collection $userCollection, int $level = 1): array
    {
        // todo: expect stack overflow

        // Checking if the user refers to himself
        $userCollection = $userCollection->filter(function ($item) {
            return $item->parent != $item->account;
        });

        // Checking whether the user has children and also point of exit from recursion.
        if (! $userCollection || ! $userCollection->count()) {
            return [$level => 0];
        }

        return [
            $level => $userCollection->count(),
            ...$this->countOfChildren($userCollection->reduce(function ($carry, $item) {
                $carry->push(...$item->childrenUsers);

                return $carry;
            }, Collection::make()), $level + 1),
        ];
    }

    protected static function newFactory()
    {
        return UserFactory::new();
    }
}
