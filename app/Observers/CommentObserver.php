<?php

namespace App\Observers;

use App\Models\Comment;
use Illuminate\Support\Facades\Log;

class CommentObserver
{
   

    public function created(Comment $comment)
    {
        Log::info('New comment created', [
            'comment_id' => $comment->id,
            'user_id' => $comment->user_id,
        ]);
    }

    public function deleted(Comment $comment)
    {
        Log::info('Comment deleted', [
            'comment_id' => $comment->id,
            'user_id' => $comment->user_id,
        ]);
    }
}


