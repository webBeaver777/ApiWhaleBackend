<?php

declare(strict_types=1);

namespace Modules\Publication\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Models\PublicationComment;
use Modules\Publication\Policies\AnswerCommentPolicy;
use Modules\Publication\Policies\CommentPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        PublicationComment::class => CommentPolicy::class,
        AnswerComment::class => AnswerCommentPolicy::class,
    ];
}
