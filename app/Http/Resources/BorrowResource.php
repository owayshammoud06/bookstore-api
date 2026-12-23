<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'payment_info' => $this->payment_info,
            'location' => $this->location,
            'borrow_date' => $this->borrow_date ? \Carbon\Carbon::parse($this->borrow_date)->format('Y-m-d') : null,
            'total_price' => $this->whenLoaded('items', function () {
                return round((float) $this->items->sum('price'), 2);
            }),
            'items' => BorrowItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
