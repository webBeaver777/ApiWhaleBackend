<?php

declare(strict_types=1);

namespace Modules\Publication\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Modules\Publication\Models\Publication;
use Modules\Subscribe\Services\SubscribeService;

class PublicationRepository
{
    private $subscribeService;

    public function __construct(
        SubscribeService $subscribeService
    ) {
        $this->subscribeService = $subscribeService;
    }

    /**
     * @return Builder
     */
    public function getPublicationsWithUser($creator_id)
    {
        return Publication::query()
            ->where('creator_id', $creator_id)
            ->with('creator')
            ->withCount('comments');
    }

    public function getLikedPublications(int $user_id, int $limit): LengthAwarePaginator
    {
        return Publication::query()
            ->whereHas('likes', function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            })
            ->withCount('comments')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    /**
     * @return Builder
     */
    public function getPublicationsWithUserFollowers($user_id = null)
    {
        $followers = $this->subscribeService->followingList($user_id);

        $follower_ids = [];

        foreach ($followers as $follower) {
            $follower_ids[] = $follower['id'];
        }

        return Publication::query()
            ->whereIn('creator_id', $follower_ids)
            ->with('creator')
            ->withCount('comments');
    }

    public function getUserMetadata(): array
    {
        $user_id = auth()->id();
        $publications = $this->getPublicationsWithUser($user_id)->get();
        $feed = $this->getPublicationsWithUserFollowers($user_id)->get();
        $followers = $this->subscribeService->followingList($user_id);

        return [
            'publications' => $publications->pluck('id'),
            'feeds' => $feed->pluck('id'),
            'followers' => $followers->pluck('id'),
        ];
    }

    public function find(int $id): mixed
    {
        return Publication::withCount('comments')
            ->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        if (Publication::where('id', $id)->delete()) {
            return true;
        }

        return false;
    }
}
