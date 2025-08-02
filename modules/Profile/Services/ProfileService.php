<?php

declare(strict_types=1);

namespace Modules\Profile\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;
use Modules\Profile\Helpers\FileHelper;
use Modules\Subscribe\Services\SubscribeService;
use Modules\User\Models\User;

class ProfileService
{
    private $user;

    private $disk;

    private array $updateData;

    private $uploadedFile;

    private $uploadedCover;

    public function __construct(
        private readonly SubscribeService $subscribe_service
    ) {
        $this->disk = env('FILES_PROVIDER', 'do');
    }

    public function update($request, $user)
    {
        $this->user = $user;

        $this->updateData = [
            'nickname' => $request->nickname ?? null,
            'social_links' => $request->social_links !== null
                ? json_decode($request->social_links, true)
                : null,
            'bio' => $request->bio ?? null,
        ];

        $this->appendAvatar($request);
        $this->appendCover($request);

        if (! $user->update($this->updateData)) {
            return null;
        }

        if (array_key_exists('cover', $this->updateData)) {
            $user->settings->cover = $this->updateData['cover'];
            $user->settings->save();
        }

        return $user;
    }

    private function appendAvatar($request)
    {
        if (null !== $this->uploadedFile = $request->file('file')) {
            $extension = Str::lower($this->uploadedFile->clientExtension());

            if ($extension === 'gif') {
                $this->updateData['avatar'] = $this->storeFileAsGif('avatars');
            } else {
                $this->updateData['avatar'] = $this->storeFile('avatars');
            }
        } elseif ($request->has('file')) {
            $this->updateData['avatar'] = null;
        }
    }

    private function appendCover($request)
    {
        if (null !== $this->uploadedFile = $request->file('cover')) {

            $extension = Str::lower($this->uploadedFile->clientExtension());

            if ($extension === 'gif') {
                $this->updateData['cover'] = $this->storeFileAsGif('covers');
            } else {
                $this->updateData['cover'] = $this->storeFile('covers');
            }
        } elseif ($request->has('cover')) {
            $this->updateData['cover'] = null;
        }
    }

    // store jpg, png
    private function storeFile($namespace)
    {
        // handle image
        $image = $this->imageHandle($this->uploadedFile);

        [$name, $filePath] = $this->getNamePath($namespace);

        // trying put as object
        try {
            Storage::disk($this->disk)->put($filePath, $image);

            match ($namespace) {
                'avatars' => $this->destructAvatar(),
                'covers' => $this->destructCover(),
            };

        } catch (Exception|Error $e) {
            throw new \Exception($e->getMessage());
        }

        return $filePath;
    }

    // store gif (animated)
    private function storeFileAsGif($namespace)
    {
        [$name, $filePath] = $this->getNamePath($namespace);

        // trying put as file
        try {
            Storage::disk($this->disk)->putFileAs($namespace, $this->uploadedFile, $name, 'public');

            match ($namespace) {
                'avatars' => $this->destructAvatar(),
                'covers' => $this->destructCover(),
            };

        } catch (Exception|Error $e) {
            throw new \Exception($e->getMessage());
        }

        return $filePath;
    }

    private function destructAvatar()
    {
        $oldFilePath = $this->user->getOriginal('avatarPath');

        if (empty($oldFilePath)) {
            return;
        }

        // trying delete
        try {
            Storage::disk($this->disk)->delete($oldFilePath);
        } catch (Exception|Error $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function destructCover()
    {
        $oldFilePath = $this->user->getOriginal('coverPath');

        if (empty($oldFilePath)) {
            return;
        }

        // trying delete
        try {
            Storage::disk($this->disk)->delete($oldFilePath);
        } catch (Exception|Error $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function getNamePath($namespace)
    {
        $name = sprintf(
            '%s-%s.%s',
            now()->timestamp,
            $this->user->account,
            $this->uploadedFile->getClientOriginalExtension()
        );

        $filePath = sprintf('%s/%s', $namespace, $name);

        return [$name, $filePath];
    }

    private function imageHandle(UploadedFile $file)
    {
        // Image::configure(['driver' => 'imagick']);

        // handle .heic
        if ($file->clientExtension() === 'heic') {
            $heicBase64 = \Maestroerror\HeicToJpg::convert($file->getRealPath())->get();
            $file = FileHelper::fromBase64($heicBase64);
        }

        try {
            $image = Image::make($file)->fit(640)->encode(null, 80);
        } catch (\Intervention\Image\Exception\NotReadableException $e) {
            throw new \Exception($e->getMessage());
        }

        return $image;
    }

    public function privacy(User $user, User $profile)
    {
        // allow all for editor
        if ($user->isEditor() || empty($profile->privacy)) {
            return [
                'tactile' => true,
                'nft' => true,
                'uniteverse' => true,
                'likes' => true,
            ];
        }

        // else default permissions
        $permissions = [];

        $isFollower = $this->isFollower($user, $profile);

        foreach ([
            'tactile',
            'nft',
            'uniteverse',
            'likes',
        ] as $item) {

            if (! array_key_exists($item, $profile->privacy)) {
                continue;
            }

            $allowed = false;

            switch ($profile->privacy[$item]) {
                case 0:
                    $allowed = true;
                    break;
                case 1:
                    if ($isFollower) {
                        $allowed = true;
                    }
                    break;
                case 2:
                    $allowed = false;
                    break;
            }

            $permissions[$item] = $allowed;
        }

        return $permissions;
    }

    private function isFollower(User $user, User $profile): bool
    {
        $followers = $this->subscribe_service
            ->followingList($user->id)
            ->pluck('id');

        return $followers->contains($profile->id);
    }
}
