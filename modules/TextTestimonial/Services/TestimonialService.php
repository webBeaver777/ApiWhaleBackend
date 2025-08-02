<?php

namespace Modules\TextTestimonial\Services;

use Illuminate\Support\Facades\Cache;
use Modules\TextTestimonial\Models\TestimonialText;

class TestimonialService
{
    public function index($request)
    {
        return Cache::remember('testimonial:'.$request->page ?? 1, 60, function () {
            return TestimonialText::query()
                ->where('status', 'accepted')
                ->orderBy('favorite', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        });
    }

    public function store($request): TestimonialText
    {
        $data = $request->all();

        $data += [
            'user_id' => auth()->id(),
            'wallet_address' => auth()->user()->account,
            'name' => auth()->user()->name,
            'nickname' => auth()->user()->nickname,
            'avatar' => auth()->user()->avatar,
        ];

        return TestimonialText::create($data);
    }
}
