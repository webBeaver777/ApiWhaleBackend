<?php

namespace App\Console\Commands;

use App\Facades\UserAction;
use App\Helpers\UserActionHelper;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;
use Modules\Post\Models\PostLike;
use Modules\TextTestimonial\Models\TestimonialText;
use Modules\User\Models\User;

class TestWebBeaverCommand extends Command
{
    protected $signature = 'app:wb';

    protected $description = 'Command webBeaver';

    public function handle()
    {
        //        $user = User::create([
        //            'name' => 'webBeaver',
        //            'parent' => 'qwerty'
        //        ]);

        $user = User::find(100);

        $post = Post::create([
            'name' => 'Test post first',
            'img' => 'test.jpg',
            'body' => 'Test body',
            'name_ru' => 'name_ru test',
            'body_ru' => 'body_ru test',
        ]);
        //
        //        UserAction::make('post.view')
        //            ->user($user)
        //            ->entity($post)
        //            ->execute();
        //        $postLike = PostLike::create([
        //            'user_id' => $user->id,
        //            'post_id' => $post->id,
        //        ]);
        //
        //        UserAction::make('post.like')
        //            ->user($user)
        //            ->entity($postLike)
        //            ->execute();
        //
        //        UserAction::make('post.like')
        //            ->user($user)
        //            ->entity($postLike)
        //            ->execute('decrement');

        //        $postComment = PostComment::create([
        //            'post_id' => $post->id,
        //            'content' => 'This is content',
        //            'user_id' => $user->id,
        //        ]);

        //        UserAction::make('post.comment')
        //            ->user($user)
        //            ->entity($postComment)
        //            ->execute();

        //        $postAnswerComment = PostAnswerComment::first();
        //
        //        UserAction::make('post.comment_answer')
        //            ->user($user)
        //            ->entity($postAnswerComment)
        //            ->execute();

        //        $textTestimonials = TestimonialText::create([
        //            'user_id' => $user->id,
        //            'wallet_address' => '21d66a15-ce66-4bc6-86dd-6ddd6f229614',
        //            'estimation' => 'All the best )'
        //        ]);
        //        UserAction::make('testimonials.active_testimonials')
        //            ->user($user)
        //            ->entity($textTestimonials)
        //            ->execute();

        //        UserActionHelper::handleLevel($user, 'global.life', 6);
        //
        //        $client = DB::connection('mongodb');
        //
        //        $userLevelRepository = $client->collection('levels')
        //            ->where('user_id', $user->id)
        //            ->get();
        //        dd($userLevelRepository);

        /* Сколько месяцев прошло с текущей даты */
        //        $now = Carbon::now();
        //        $someDate = Carbon::parse('2024-01-15');
        //
        //        $diffInMonths = $now->diffInMonths($someDate);
        //
        //        dd($diffInMonths);
        dd(now()->subMonths(3));
    }
}
