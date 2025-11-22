<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ReviewResource;
class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      $user = $request->user();

        return [
            "title" => $this->title,
            "author" => $this->author,
            "description" => $this->description,
            "cover_image" => $this->cover_image,
           'categories' => $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                ];
            }),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
            'downloaded' => $user ? $this->downloads()->where('user_id', $user->id)->exists() : null,
            'favourited' => $user ? $this->favourites()->where('user_id', $user->id)->exists() : null,
        ];
    }
}