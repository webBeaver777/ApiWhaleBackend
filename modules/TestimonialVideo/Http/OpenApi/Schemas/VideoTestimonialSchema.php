<?php

declare(strict_types=1);

namespace Modules\TestimonialVideo\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Boolean;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Integer;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class VideoTestimonialSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('VideoTestimonial', [
            new Id,
            new Str('title'),
            new Str('description'),
            new Str('person_name'),
            new Str('video_link'),
            new Str('image_mobile'),
            new Str('image_desktop'),
            new Str('image'),
            new Boolean('priority'),
            new Integer('rating'),
            new Datetime('created_at'),
        ]);
    }
}
