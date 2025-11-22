<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\ReviewResource;
use App\Models\Book;
use App\Models\Download;
use App\Models\Favourite;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    protected $table = 'favourits';
    
  

public function index(Request $request)
{
    $query = Book::query();

    // البحث حسب العنوان أو المؤلف
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('title', 'like', "%{$searchTerm}%")
              ->orWhere('author', 'like', "%{$searchTerm}%");
        });
    }

    // التصفية حسب التصنيف (اختياري)
    if ($request->filled('category_id')) {
        $query->whereHas('categories', function ($q) use ($request) {
            $q->where('categories.id', $request->category_id);
        });
    }

    $books = $query->with(['categories', 'reviews'])->paginate(10);

    return BookResource::collection($books);
}

public function show(Book $book)
{
    // Laravel تلقائيًا تجلب الكتاب بناءً على ID من الرابط
    // إذا لم يوجد، تُرجع 404 تلقائيًا
    return new BookResource($book);
}


public function store(StoreBookRequest $request)
{
    // تخزين صورة الغلاف (إذا وُجدت)
    $coverPath = null;
    if ($request->hasFile('cover_image')) {
        $coverPath = $request->file('cover_image')->store('covers', 'public');
    }

    // تخزين ملف PDF
    $pdfPath = $request->file('pdf_path')->store('books', 'public');

    // إنشاء الكتاب
    $book = Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'description' => $request->description,
        'cover_image' => $coverPath,
        'pdf_path' => $pdfPath,
        'category_id' => $request->category_id,
    ]);

    return response()->json([
        'message' => 'Book created successfully.',
        'book' => new BookResource($book)
    ], 201);

}

public function addFavorite(Book $book, Request $request)
{
    // تحقق إذا كان الكتاب مضافًا مسبقًا إلى المفضلة
    $existingFavorite = $request->user()->favourites()->where('book_id', $book->id)->first();

    if ($existingFavorite) {
        return response()->json([
            'message' => 'Book is already in favorites.'
        ], 400);
    }

    // إضافة الكتاب إلى المفضلة
    Favourite::create([
        'user_id' => $request->user()->id,
        'book_id' => $book->id
    ]);

    return response()->json([
        'message' => 'Book added to favorites successfully.'
    ], 201);
}



public function removeFavorite(Book $book, Request $request)
{
    $user = $request->user();

    // البحث عن السجل في جدول favourites
    $favorite = $user->favourites()->where('book_id', $book->id)->first();

    if (!$favorite) {
        return response()->json([
            'message' => 'Book is not in favorites.'
        ], 400);
    }

    // حذف السجل
    $favorite->delete();

    return response()->json([
        'message' => 'Book removed from favorites successfully.'
    ], 200);
}




public function downloadBook(Book $book)
{
    $user = Auth::user();

    // تسجيل التحميل (إذا لم يُسجّل مسبقًا)
    $existingDownload = $user->downloads()->where('book_id', $book->id)->first();
    if (!$existingDownload) {
        Download::create([
            'user_id' => $user->id,
            'book_id' => $book->id
        ]);
    }

    // دائمًا أعد رابط التحميل
    return response()->json([
        'message' => 'Download allowed.',
        'download_url' => asset('storage/' . $book->pdf_path)
    ], 200);
}




public function addReview(Book $book, StoreReviewRequest $request)
{
    $user = $request->user();

    // تحقق إذا قام المستخدم بتقييم هذا الكتاب مسبقًا
    $existingReview = $user->reviews()->where('book_id', $book->id)->first();

    if ($existingReview) {
        return response()->json([
            'message' => 'You have already reviewed this book.'
        ], 400);
    }

    // إنشاء التقييم
    Review::create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'rating' => $request->rating,
        'review_text' => $request->review_text,
    ]);

    return response()->json([
        'message' => 'Review added successfully.'
    ], 201);
}




public function getReviews(Book $book)
{
    $reviews = $book->reviews()->with('user')->latest()->get();
    return ReviewResource::collection($reviews);
}

public function update(UpdateBookRequest $request, Book $book)
{
    $data = $request->validated();

    // تحديث صورة الغلاف (إذا وُجدت)
    if ($request->hasFile('cover_image')) {
        // حذف الصورة القديمة (إذا وُجدت)
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
    }

    // تحديث ملف PDF (إذا وُجد)
    if ($request->hasFile('pdf_path')) {
        if ($book->pdf_path) {
            Storage::disk('public')->delete($book->pdf_path);
        }
        $data['pdf_path'] = $request->file('pdf_path')->store('books', 'public');
    }

    $book->update($data);

    return response()->json([
        'message' => 'Book updated successfully.',
        'book' => new BookResource($book)
    ], 200);
}




public function destroy(Book $book)
{
    // التحقق من أن المستخدم هو admin
    if (auth()->user()->role !== 'admin') {
        return response()->json([
            'message' => 'Unauthorized.'
        ], 403);
    }

    // حذف الملفات المرتبطة
    if ($book->cover_image) {
        Storage::disk('public')->delete($book->cover_image);
    }
    if ($book->pdf_path) {
        Storage::disk('public')->delete($book->pdf_path);
    }

    // حذف الكتاب
    $book->delete();

    return response()->json([
        'message' => 'Book deleted successfully.'
    ], 200);
}





























}
