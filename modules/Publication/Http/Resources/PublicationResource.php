<?php

declare(strict_types=1);

namespace Modules\Publication\Http\Resources;

use App\Facades\UserAction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Publication\Http\OpenApi\Schemas\PublicationSchema;
use Modules\Publication\Models\Publication;
use Modules\User\Models\User;

/**
 * @property Publication $resource
 */
#[PublicationSchema]
class PublicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $this->incrementViewCount();

        if (auth()->user() instanceof User) {

            UserAction::make('publication.view')
                ->user(auth()->user())
                ->entity($this->resource)
                ->execute();
        }

        return [
            'id' => $this->whenNotNull($this->resource->id),
            'content' => $this->whenNotNull($this->resource->content),
            'image_desktop' => $this->whenNotNull($this->resource->getImageDesktop()),
            'image_mobile' => $this->whenNotNull($this->resource->getImageMobile()),
            'created_at' => $this->whenNotNull($this->resource->created_at),
            'likes' => $this->whenNotNull($this->resource->like_count),
            'views' => $this->whenNotNull($this->resource->view_count),
            'my_like' => $this->whenNotNull($this->resource->myLike()),
            'comments' => $this->whenNotNull($this->resource->getCount()),
            'creator' => $this->whenNotNull($this->resource->creator),
        ];
    }

    public function incrementViewCount()
    {
        $this->resource->increment('view_count');

        $config = $this->resource->config;

        if (empty($config)) {
            $this->resource->config()->create([
                'view_count' => 1,
            ]);
        } else {
            $config->increment('view_count');
        }
    }
}
