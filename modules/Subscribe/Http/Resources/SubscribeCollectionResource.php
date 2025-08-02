<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\Subscribe\Http\OpenApi\Schemas\SubscribeCollectionSchema;

#[SubscribeCollectionSchema]
class SubscribeCollectionResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }

    public function paginationInformation($request, $paginated, $default)
    {
        unset($default['links']);
        unset($default['meta']);

        $default['page'] = $paginated['current_page'];
        $limit = $request->get('limit') ?? 20;
        $default['total'] = (int) ceil($paginated['total'] / $limit);
        if ($default['total'] == 0) {
            $default['total'] = 1;
        }

        return $default;
    }
}
