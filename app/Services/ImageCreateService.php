<?php

namespace App\Services;

use App\Models\Image;
use Exception;
use Illuminate\Http\JsonResponse;

class ImageCreateService
{
    /**
     * @throws Exception
     */
    public function create($file, $platform = '', $type = '', $folder = 'images')
    {
        if ($type) {
            putenv('MEDIA_FORMAT_FILE='.$type);
        }

        $image = Image::create();
        $result = [];
        switch ($platform) {
            case '':
                $image->addMedia($file)->addCustomHeaders(config('media-library.remote.extra_headers'))->toMediaCollection($folder);

                $result[] = [
                    'id' => $image->id,
                    'desktop' => $image->getFirstMedia($folder)->getUrl(),
                    'mobile' => $image->getFirstMedia($folder)->getUrl(),
                ];
                break;

            case 'desktop':
                $image->addMedia($file)->toMediaCollection($folder);
                $result[] = [
                    'id' => $image->id,
                    'desktop' => $image->getFirstMedia($folder)->getUrl(),
                ];
                break;

            case 'mobile':
                $image->addMedia($file)->toMediaCollection($folder);
                $result[] = [
                    'id' => $image->id,
                    'mobile' => $image->getFirstMedia($folder)->getUrl(),
                ];
                break;

            default:
                throw new Exception('Parameter platform is not valid', 422);
        }

        return $result;
    }

    public function destroy($id): JsonResponse
    {
        $image = Image::findOrFail($id);
        $image->delete();

        return response()->json(['Image delete' => 'OK']);
    }
}
