<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
     protected $guarded=[
        "id"
    ];



    public function favourites()
{
    return $this->hasMany(Favourite::class);
}

public function downloads()
{
    return $this->hasMany(Download::class);
}

public function reviews()
{
    return $this->hasMany(Review::class);
}

// العلاقة مع التصنيفات (Many-to-Many)
public function categories()
{
    return $this->belongsToMany(Category::class, 'books_categories');
}

 public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')
                    ->latest();


}
}
