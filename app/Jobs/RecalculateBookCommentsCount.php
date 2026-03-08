<?php

namespace App\Jobs;

use App\Models\Book;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecalculateBookCommentsCount implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    
    public function handle(): void
    {
        

   
        Book::query()->each(function (Book $book) {
            $count = $book->comments()->count();

            $book->update([
                'comments_count' => $count,
            ]);
        });
    }
    
}
