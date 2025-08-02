<?php

namespace Modules\Publication\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use App\Models\Image;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Publication\Models\Publication;
use Modules\Subscribe\Services\SubscribeService;
use Modules\User\Http\Resources\UserResourceCollection;
use Modules\User\Models\User;
use OpenApi\Attributes as OA;

class PublicationDiscoverController extends BaseController
{
    public function __construct(
        private SubscribeService $subscribeService
    ) {}

    #[OA\Get(path: '/api/v1/publications-discover', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PublicationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function getDiscoverPublications(): JsonResponse
    {
        $rate = $this->rateByTime();

        $computed_rating = "($rate * rating) as computed_rating";

        // Выполнение запроса через модель
        $query = Publication::select(
            'id',
            'created_at',
            DB::raw('CURRENT_DATE as date_now'),
            DB::raw($computed_rating),
            'content',
            'like_count',
            'view_count',
            'image_id',
            'creator_id',
            'rating'
        );

        if (auth()->check()) {
            $query->where('creator_id', '!=', auth()->id());
        }

        $query->orderBy('computed_rating', 'desc')
            ->orderBy('created_at', 'desc');

        $publications = $query->paginate(10);

        $arr_images = $this->prepareImages($publications);

        $items = [];
        foreach ($publications as $key => $publication) {

            $image = $arr_images[$key] ?? null;
            // $image = Image::where('id', $publication->image_id)->first();
            $items[] = [
                'id' => $publication->id,
                'created_at' => Carbon::parse($publication->created_at)->format('Y-m-d H:i:s'),
                'date' => $publication->date_now,
                'computed_rating' => $publication->computed_rating,
                'rating' => $publication->rating,
                'content' => $publication->content,
                'likes' => $publication->like_count,
                'views' => $publication->view_count,
                'image_desktop' => $image ? $image->getFirstMedia('images')->getUrl() : null,
                'image_mobile' => $image ? $image->getFirstMedia('images')->getUrl() : null,
                'my_like' => $publication->myLike(),
                'comments' => $publication->comments()->count(),
                'creator' => $publication->creator,
            ];
        }

        return response()->json([
            'data' => $items,
            'current_page' => $publications->currentPage(),
            'per_page' => $publications->perPage(),
            'total' => $publications->total(),
        ]);
    }

    public function getDiscoverUsers(Request $request)
    {
        $rate = $this->rateByTime();

        $computed_rating = "($rate * rating)";
        $page = $request->page ?? 1;
        $limit = $request->limit ?? 3;

        $query = Publication::select(
            'creator_id',
            DB::raw('MAX('.$computed_rating.') as max_computed_rating')
        )
            ->where('creator_id', '!=', auth()->id())
            ->groupBy('creator_id')
            ->orderBy('max_computed_rating', 'desc')
            ->take(50);

        // get authors list
        $creator_ids = $query->pluck('creator_id');

        if (auth()->check()) {
            // get all my followers
            $followers_ids = $this->subscribeService
                ->followingList(auth()->id())
                ->pluck('id');

            // author list correction
            $creator_ids = $creator_ids->diff($followers_ids);
        }

        $skip = ($page - 1) * $limit;

        $user_ids = $creator_ids
            ->skip($skip)
            ->take($limit)
            ->values();

        // get users data
        $users = User::whereIn('id', $user_ids)->get();

        return [
            'data' => UserResourceCollection::make($users),
            'current_page' => (int) $page,
            'last_page' => ceil(count($creator_ids) / $limit),
        ];
    }

    private function rateByTime(): string
    {
        /**
         *  0 -- 5 days = 1000 rate
         *  5 - 10 days = 100 rate
         * 10 - 20 days = 10 rate
         * 20 - 60 days = 5 rate
         *    > 60 days = 1 rate
         */

        return 'CASE
                    WHEN DATEDIFF(CURRENT_DATE, DATE(created_at)) <= 5 THEN 1000
                    WHEN DATEDIFF(CURRENT_DATE, DATE(created_at)) > 5 AND DATEDIFF(CURRENT_DATE, DATE(created_at)) <= 10 THEN 100
                    WHEN DATEDIFF(CURRENT_DATE, DATE(created_at)) > 10 AND DATEDIFF(CURRENT_DATE, DATE(created_at)) <= 20 THEN 10
                    WHEN DATEDIFF(CURRENT_DATE, DATE(created_at)) > 20 AND DATEDIFF(CURRENT_DATE, DATE(created_at)) <= 60 THEN 5
                    ELSE 1
                END';
    }

    private function prepareImages($publications)
    {
        // prepare images begin
        $image_ids = array_filter($publications->pluck('image_id')->toArray());

        if (! $image_ids) {
            return [];
        }

        $image_ids_ordered = implode(',', $image_ids);

        $images = Image::whereIn('id', $image_ids)
            ->orderByRaw("FIELD(id, $image_ids_ordered)")
            ->get();

        $i = 0;
        $arr_images = [];
        foreach ($image_ids as $key => $image_id) {
            $arr_images[$key] = $images->get($i);
            $i++;
        }

        return $arr_images;
        // prepare images end
    }
}
