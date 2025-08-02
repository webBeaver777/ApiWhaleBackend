<?php

declare(strict_types=1);

namespace Modules\Publication\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\Publication\Http\OpenApi\Schemas\PublicationCollectionSchema;

#[PublicationCollectionSchema]
class PublicationResourceCollection extends ResourceCollection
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

        $limit = $request->get('limit') ?? 10;
        $default['page'] = $paginated['current_page'];
        $default['total'] = (int) ceil($paginated['total'] / $limit);

        return $default;
    }
}
