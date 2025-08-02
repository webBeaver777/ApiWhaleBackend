<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ticket\Http\OpenApi\Schemas\TicketSchema;
use Modules\Ticket\Models\Ticket;
use Modules\User\Http\Resources\UserResource;

/**
 * @property Ticket $resource
 */
#[TicketSchema]
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     *
     * @OA\Schema(
     *     schema="TicketResource",
     *     title="Ticket Resource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         description="Ticket ID"
     *     ),
     *     @OA\Property(
     *         property="topic_id",
     *         type="integer",
     *         description="Topic ID"
     *     ),
     * )
     */
    public function toArray(Request $request): array
    {
        $language = $request->input('lang', 'en');

        return [
            'id' => $this->resource->id,
            'topic_id' => $this->resource->topic_id,
            'topic' => $this->when(
                $this->resource->topic || $this->resource->custom_topic,
                fn() => $this->getTopicData($language)
            ),
            'custom_topic' => $this->resource->custom_topic,
            'status_id' => $this->resource->status_id,
            'status' => TicketStatusResource::make($this->resource->status),
            'admin_id' => $this->resource->admin_id,
            'admin' => UserResource::make($this->resource->admin),
            'author_id' => $this->resource->user_id,
            'user' => UserResource::make($this->resource->user),
            'email' => $this->resource->email,
            'allow_feedback' => (bool) $this->resource->allow_feedback,
            'unread_count' => $this->whenNotNull($this->resource->messages_count),
            'incident_date' => $this->resource->incident_date,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }

    /**
     * Get topic data with translations
     */
    private function getTopicData(string $language): array
    {
        if ($this->resource->custom_topic) {
            return $this->getCustomTopicData($language);
        }

        return $this->getRegularTopicData();
    }

    /**
     * Get custom topic data
     */
    private function getCustomTopicData(string $language): array
    {
        return [
            'id' => $this->resource->topic_id,
            'title' => $this->resource->custom_topic,
            'translations' => [
                $language => [
                    'title' => $this->resource->custom_topic
                ]
            ]
        ];
    }

    /**
     * Get regular topic data with translations
     */
    private function getRegularTopicData(): array
    {
        $translations = $this->getTopicTranslations();
        $baseTitle = $translations['en']['title'] ?? '';

        return [
            'id' => $this->resource->topic_id,
            'title' => $baseTitle,
            'translations' => $translations
        ];
    }

    /**
     * Get topic translations
     *
     * @return array<string, array<string, string>>
     */
    private function getTopicTranslations(): array
    {
        $translations = [];
        $translationModels = $this->resource->topic->translations()
            ->where('field', 'title')
            ->get();

        foreach ($translationModels as $translation) {
            $translations[$translation->language] = [
                'title' => $translation->text
            ];
        }

        return $translations;
    }
}
