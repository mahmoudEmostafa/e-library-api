<?php

namespace App\Jobs;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateCommentCount implements ShouldQueue
{
   use Queueable;

    public string $type;
    public int $id;

    public function __construct(string $type, int $id)
    {
        $this->type = $type;
        $this->id   = $id;
    }

    public function handle(): void
    {
        if ($this->type === Book::class) {
            Book::where('id', $this->id)->increment('comments_count');
        }

        if ($this->type === Review::class) {
            Review::where('id', $this->id)->increment('comments_count');
        }
    }
}
