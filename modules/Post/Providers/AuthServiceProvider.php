<?php

declare(strict_types=1);

namespace Modules\Post\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Policies\PostAnswerCommentPolicy;
use Modules\Post\Policies\PostPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Post::class => PostPolicy::class,
        PostAnswerComment::class => PostAnswerCommentPolicy::class,
    ];
}
