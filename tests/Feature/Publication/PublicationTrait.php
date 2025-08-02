<?php

namespace Tests\Feature\Publication;

use Modules\Publication\Models\AnswerComment;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationComment;

trait PublicationTrait
{
    public function createPublication($user_id): Publication
    {
        $response = $this->authUserId($user_id)
            ->post('/api/v1/publications', [
                'content' => 'This is first publication',
            ])
            ->assertStatus(201);

        return Publication::find($this->getId($response));
    }

    public function createPublicationComment($user_id, Publication $publication): PublicationComment
    {
        $response = $this->authUserId($user_id)
            ->post('/api/v1/comments/'.$publication->id.'/create', [
                'content' => 'This is first comment',
            ])
            ->assertStatus(201);

        return PublicationComment::find($this->getId($response));
    }

    public function createPublicationCommentAnswer($user_id, PublicationComment $comment): AnswerComment
    {
        $response = $this->authUserId($user_id)
            ->post('/api/v1/answer-comments/create', [
                'content' => 'This is first answer comment',
                'publication_comment_id' => $comment->id,
            ])
            ->assertStatus(201);

        return AnswerComment::find($this->getId($response));
    }
}
