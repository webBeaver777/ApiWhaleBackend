<?php

namespace App\Http\Controllers;

use App\Services\ImageCreateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImageCreateController extends Controller
{
    private ImageCreateService $service;

    public function __construct(ImageCreateService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request): ?JsonResponse
    {
        $request->validate([
            'image' => 'required',
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $parameter = '';
            $folder = 'images';
            $type = 'jpg';
            if ($request->has('parameter')) {
                $parameter = $request->get('parameter');
            }
            if ($request->has('type')) {
                $type = $request->get('type');
            }
            if ($request->has('folder')) {
                $folder = $request->get('folder');
            }

            return response()->json($this->service->create($file, $parameter, $type, $folder));
        }
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->service->destroy($id);
    }
}
