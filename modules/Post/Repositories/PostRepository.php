<?php

declare(strict_types=1);

namespace Modules\Post\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Post\Http\RequestQueries\PostRequestQuery;
use Modules\Post\Models\Post;

class PostRepository
{
    /**
     * Returns all posts.
     */
    public function getAll($queryPosts, $request): \Illuminate\Pagination\Paginator
    {
        return $queryPosts
            ->orderBy('created_at', 'desc')
            ->simplePaginate($request->limit);
    }

    /**
     * Return favorite posts
     */
    public function getFavorite(PostRequestQuery $query): Collection
    {
        return $this->postQuery()
            ->withCategory()
            ->withCount('likes')
            ->where('is_favorite', 1)
            ->categoryIds($query->categoryIds)
            ->categoryTopic($query->categoryTopic)
            ->get();
    }

    public function queryAllPosts(PostRequestQuery $postRequestQuery)
    {
        // Start the query
        $query = Post::query();

        // Filters
        $query->where(function ($q) {
            $q->where('publication_at', '<=', now())
                ->orWhereNull('publication_at');
        })
            ->where('is_favorite', 0)
            ->nonArchived()
            ->categoryIds($postRequestQuery->categoryIds)
            ->categoryTopic($postRequestQuery->categoryTopic);

        // Eager loading category and likes count
        $query->withCategory()->withCount('likes');

        // Ordering
        $query->orderBy('created_at', 'desc');

        return $query;
    }

    public function getHomePosts()
    {
        $news = $this->postQuery()
            ->categoryTopic('news')
            ->limit(3);

        $events = $this->postQuery()
            ->categoryTopic('events')
            ->limit(3);

        return Cache::remember('posts_home', 300, function () use ($news, $events) {
            return $news->union($events)->get();
        });
    }

    private function postQuery()
    {
        return Post::query()
            ->nonArchived()
            ->orderBy('created_at', 'desc');
    }

    public function find(int $id)
    {
        return Post::with('category')
            ->withCount('likes')
            ->findOrFail($id);
    }

    public function getLanding()
    {
        return Post::query()
            ->withCount('likes')
            ->orderBy('is_favorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(3);
    }
}
