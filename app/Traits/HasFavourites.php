<?php

namespace App\Traits;

use App\Models\Book;

trait HasFavourites
{
    public function hasBookInFavourites(Book $book): bool
    {
        return $this->favourites()
            ->where('book_id', $book->id)
            ->exists();
    }

    public function addBookToFavourites(Book $book): void
    {
        $this->favourites()->create([
            'book_id' => $book->id,
        ]);
    }

    public function removeBookFromFavourites(Book $book): bool
    {
        return (bool) $this->favourites()
            ->where('book_id', $book->id)
            ->delete();
    }
}
