<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return
            [
                'id' => $this->id,
                'title' => $this->title,
                'price' => $this?->price,
                'quantity' => $this->quantity,
                'description' => $this->when($request->routeIs('books.show'), $this->description),
                'cover_url' => asset('storage/' . ($this->cover_path ?? 'books/default.jpg')),
                'author' => $this->whenLoaded('author', fn() => ['id' => $this->author->id, 'name' => $this->author->name]),
                'category' => $this->whenLoaded('category', fn() => ['id' => $this->category->id, 'name' => $this->category->name]),
                //  'category' => $this->category->name
            ];
    }
}
