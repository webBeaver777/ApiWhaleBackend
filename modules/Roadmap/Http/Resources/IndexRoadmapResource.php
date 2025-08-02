<?php

namespace Modules\Roadmap\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexRoadmapResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'date' => $this->date,
            'sort' => $this->sort_id,
            'quarterly_date' => $this->quarterly_date,
            'done' => $this->done,
        ];
    }
}
