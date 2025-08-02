<?php

namespace Modules\About\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\About\Http\OpenApi\Schemas\AboutIndexCollectionSchema;

#[AboutIndexCollectionSchema]
class IndexAboutResource extends JsonResource
{
    public function toArray(Request $request): ?array
    {
        $result = [];
        foreach ($this as $item) {
            foreach ($item as $value) {
                $result = [
                    'id' => $value->translatable_id,
                    'name' => 'block'.$value->translatable_id,
                    'language' => [
                        'title' => self::getLanguage($item, 'title'),
                        'content' => self::getLanguage($item, 'content'),
                    ],
                ];
            }
        }

        return $result;
    }

    public static function getLanguage($translations, $field): ?array
    {
        $result = [];
        foreach ($translations as $translation) {
            if ($translation->field == $field) {
                $result += [$translation->language => $translation->text];
            }
        }

        return $result;
    }
}
