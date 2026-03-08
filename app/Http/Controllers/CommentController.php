<?php

namespace App\Http\Controllers;

use App\Events\CommentCreated;
use App\Http\Resources\CommentResource;
use App\Jobs\UpdateCommentCount;
use App\Models\Book;
use App\Models\Comment;
use App\Models\Review;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function addBookComment(Book $book, Request $request)
    {
        $request->validate([
            'body' => 'required|string'
        ]);
      $comment = $book->comments()->create([
            'user_id' => current_user()->id,
             'body' => $request->body,
              ]);
        event(new CommentCreated($comment));
        UpdateCommentCount::dispatch(
        get_class($book),
        $book->id
    );

        return response()->json([
            'message' => 'Comment added successfully.'
        ], 201);

    }

    public function addReviewComment(Review $review, Request $request)
    {
        $request->validate([
            'body' => 'required|string'
        ]);

        $review->comments()->create([
            'user_id' => current_user()->id,
            'body' => $request->body,
        ]);

        return response()->json([
            'message' => 'Comment added successfully.'
        ], 201);
    }

    public function getBookComments(Book $book)
    {
        $book->load('comments.user');

        return CommentResource::collection($book->comments);
    }

    public function getReviewComments(Review $review)
    {
        $review->load('comments.user');

        return CommentResource::collection($review->comments);
    }

    public function deleteComment(Comment $comment)
    {
        $user = current_user();

        // admin أو صاحب التعليق فقط
        if ($comment->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized.'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.'
        ], 200);
    }
}
