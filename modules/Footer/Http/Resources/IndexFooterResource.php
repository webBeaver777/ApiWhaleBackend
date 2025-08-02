<?php

namespace Modules\Footer\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Footer\Http\OpenApi\Schemas\FooterIndexCollectionSchema;

#[FooterIndexCollectionSchema]
class IndexFooterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'socialNetworks' => self::getSocialNetworks($this),
            'serviceInfo' => self::getFooterItems($this, 'service-info'),
            'menu' => self::getMenu($this),
            'allRight' => self::getFooterItems($this, 'all-right'),
        ];
    }

    public static function getSocialNetworks($items): array
    {
        $result = [];
        $items->map(function ($item) use (&$result) {
            if ($item->type === 'social' && ! empty($item->link)) {
                $result[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'link' => $item->link,
                    'icon' => $item->icon,
                ];
            }
        });

        return $result;
    }

    public static function getMenu($items): array
    {
        $result = [];
        $items->map(function ($item) use (&$result) {
            if ($item->type === 'menu' && empty($item->parent_id)) {
                $result[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'languages' => self::getLanguage($item->translations, 'title'),
                    'children' => self::getFooterItems($item->children, 'menu'),
                    'icon' => $item->icon,
                ];
            }
        });

        return $result;
    }

    public static function getFooterItems($items, $type): array
    {
        $result = [];
        $items->map(function ($item) use (&$result, $type) {
            if ($item->type === $type) {
                $result[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'icon' => $item->icon,
                    'languages' => self::getLanguage($item->translations, 'title'),
                ];
            }
        });

        return $result;
    }

    public static function getLanguage($translations, $field): array
    {
        $result = [];
        foreach ($translations as $translation) {
            if ($translation->field === $field) {
                $result += [
                    $translation->language => [
                        'title' => $translation->text,
                        'link' => $translation->link,
                    ],
                ];
            }
        }

        return $result;
    }
}
