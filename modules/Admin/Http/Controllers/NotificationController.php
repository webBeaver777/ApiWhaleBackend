<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\NotificationStoreRequest;
use Modules\Admin\Http\Requests\NotificationUpdateRequest;
use Modules\Admin\Http\Resources\NotificationResource;
use Modules\Notification\Models\Notification;
use Websockets;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::whereIn('type', [
            'news',
            'academy',
            'general',
            'auth',
        ])->latest()->paginate(10);

        return NotificationResource::collection($notifications);
    }

    public function show(Request $request, Notification $notification)
    {
        return NotificationResource::make($notification);
    }

    public function store(NotificationStoreRequest $request)
    {
        $instance = new Notification;
        $instance->type = $request->type;

        $instance->save();

        $instance->title()->createMany($request->title);
        $instance->content()->createMany($request->content);

        Websockets::event('notification-notify-create')
            ->toData($this->buildData($instance, $request))
            ->send('Notification create');

        return response()->json(NotificationResource::make($instance->refresh()));
    }

    public function update(NotificationUpdateRequest $request, int $id)
    {
        $instance = Notification::find($id);
        $instance->type = $request->type;

        $instance->save();

        $instance->title()->delete();
        $instance->content()->delete();

        $instance->title()->createMany($request->title);
        $instance->content()->createMany($request->content);

        return response()->json(NotificationResource::make($instance->refresh()));
    }

    public function destroy(Request $request, int $id)
    {
        $instance = Notification::find($id);
        $instance->delete();

        return response()->json($id);
    }

    private function buildData($notification, $request)
    {
        $titleEn = $request->title[0]['text'];
        $titleRu = $request->title[1]['text'];

        $contentEn = $request->content[0]['text'];
        $contentRu = $request->content[1]['text'];

        return [
            'id' => $notification->id,
            'title' => [
                'en' => $titleEn,
                'ru' => $titleRu,
            ],
            'content' => [
                'en' => $contentEn,
                'ru' => $contentRu,
            ],
            'type' => $request->type,
            'status' => [
                'id' => null,
                'notification_id' => $notification->id,
                'user_id' => null,
                'is_read' => false,
                'read_at' => null,
            ],
            'created_at' => now(),
        ];
    }
}
