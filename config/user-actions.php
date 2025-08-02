<?php

use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;
use Modules\Post\Models\PostLike;
use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;
use Modules\TextTestimonial\Models\TestimonialText;
use Modules\User\Models\User;

return [
    'publication.like' => [
        'user' => User::class,
        'entity' => Publication::class,
    ],
    'publication.comment' => [
        'user' => null,
        'entity' => PublicationComment::class,
    ],
    'publication.comment_answer' => [
        'user' => null,
        'entity' => AnswerComment::class,
    ],
    'publication.view' => [
        'user' => User::class,
        'entity' => Publication::class,
    ],
    'publication.view_link' => [
        'user' => null,
        'entity' => Publication::class,
    ],
    'post.view' => [
        'user' => null,
        'entity' => null,
    ],
    'post.like' => [
        'user' => User::class,
        'entity' => PostLike::class,
    ],
    'post.comment' => [
        'user' => null,
        'entity' => PostComment::class,
    ],
    'post.comment_answer' => [
        'user' => null,
        'entity' => PostAnswerComment::class,
    ],
    'subscribe.follow' => [
        'user' => User::class,
        'entity' => User::class,
    ],
    'profile.share' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.change_avatar' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.change_social' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.change_bio' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.change_name' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.change_nickname' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.active_share' => [
        'user' => User::class,
        'entity' => null,
    ],
    'profile.passive_views' => [
        'user' => User::class,
        'entity' => null,
    ],
    'testimonial.store' => [
        'user' => null,
        'entity' => TestimonialText::class,
    ],
];
