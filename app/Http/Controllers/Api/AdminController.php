<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Download;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getStats()
    {
        // التحقق من أن المستخدم admin
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $totalBooks = Book::count();
        $totalUsers = User::count();
        $totalDownloads = Download::count();
        $totalReviews = Review::count();
        $averageRating = Review::avg('rating') ?? 0;

        // أكثر الكتب تحميلًا
        $mostDownloadedBook = Book::withCount('downloads')
            ->orderBy('downloads_count', 'desc')
            ->first();

        // أكثر الكتب تقييمًا
        $highestRatedBook = Book::withAvg('reviews', 'rating')
            ->orderBy('reviews_avg_rating', 'desc')
            ->first();

        return response()->json([
            'total_books' => $totalBooks,
            'total_users' => $totalUsers,
            'total_downloads' => $totalDownloads,
            'total_reviews' => $totalReviews,
            'average_rating' => round($averageRating, 2),
            'most_downloaded_book' => $mostDownloadedBook ? [
                'id' => $mostDownloadedBook->id,
                'title' => $mostDownloadedBook->title,
                'downloads' => $mostDownloadedBook->downloads_count
            ] : null,
            'highest_rated_book' => $highestRatedBook ? [
                'id' => $highestRatedBook->id,
                'title' => $highestRatedBook->title,
                'average_rating' => round($highestRatedBook->reviews_avg_rating, 2)
            ] : null,
        ]);
    }
}