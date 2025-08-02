<?php

declare(strict_types=1);

namespace Modules\Post\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Post\Http\RequestQueries\PostRequestQuery;
use Modules\Post\Repositories\PostRepository;

class PostsResource extends JsonResource
{
    public function __construct(
        private PostRepository $posts,
    ) {}

    public function toArray(Request $request)
    {
        $query = PostRequestQuery::make($request);

        // query builder for all posts
        $queryPosts = $this->posts->queryAllPosts($query);

        // total posts
        $totalPosts = $queryPosts->count();

        // total pages
        $totalPages = (int) ceil($totalPosts / $request->limit);

        $allPostList = $this->posts->getAll($queryPosts, $request);

        // show favorites for (page = 1) and (favorite = 1)
        $favoritePostList = [];
        if ($request->page === 1 && (int) $request->favorite) {
            // favorites
            $favoritePostList = $this->posts->getFavorite($query);
        }

        return [
            'data' => [
                'page' => $request->page,
                'total' => $totalPages,
                'favorite_posts' => new PostResourceCollection($favoritePostList),
                'all_posts' => new PostResourceCollection($allPostList),
            ],
        ];
    }
}
