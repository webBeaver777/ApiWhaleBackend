<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\User\Models\User;

class UserAvatarRepository
{
    /**
     * Delete a user avatar.
     */
    public function save(UploadedFile $file, string $name): false|string
    {
        $directory = 'avatars';
        $name = $name.'.'.$file->getClientOriginalExtension();
        $saved = Storage::disk('do')->putFileAs($directory, $file, $name, 'public');

        return $saved ? "$directory/$name" : false;
    }

    /**
     * Delete a user avatar.
     */
    public function saveByUser(UploadedFile $file, User $user): false|string
    {
        return $this->save($file, $user->account);
    }

    /**
     * Delete an avatar by path.
     */
    public function delete(string $path): bool
    {
        return Storage::disk('do')->delete($path);
    }

    /**
     * Delete an avatar by a user.
     */
    public function deleteByUser(User $user): bool
    {
        if (! $user->avatar) {
            return false;
        }

        $delete = $this->delete($user->avatar);

        if (! $delete) {
            return false;
        }

        $delete = $user->update(['avatar' => null]);

        if (! $delete) {
            return false;
        }

        return true;
    }
}
