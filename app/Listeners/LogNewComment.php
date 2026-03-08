<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogNewComment
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentCreated $event): void
    {
        Log::info('New comment added', [
            'comment_id' => $event->comment->id,
            'user_id' => $event->comment->user_id,
            'type' => get_class($event->comment->commentable),
            'commentable_id' => $event->comment->commentable_id,
        ]);
    }
}
