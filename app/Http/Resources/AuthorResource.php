<?php

namespace App\Http\Resources;

use App\Http\Resources\BookResource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return
            [
                'id' => $this->id,
                'name' => $this->name,
                'books' => BookResource::collection($this->whenLoaded('books')),
            ];
    }
}
