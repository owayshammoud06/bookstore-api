<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return
            [
                'id' => $this->id,
                'name' => $this->name,
                'author' => $this-> whenLoaded('author' , fn()=> $this->author->name) , 
                'books' => $this-> whenLoaded('books' , fn()=>BookResource::collection($this->books)) 
            ];
    }
}
