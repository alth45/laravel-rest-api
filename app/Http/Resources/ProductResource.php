<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            // 'price'       => $this->price,
            'price_formatted' => 'Rp ' . number_format($this->price, 0, ',', '.'),
            'stock'       => $this->stock,
            'is_available' => $this->stock > 0,
            'created_at'  => $this->created_at->format('d-m-Y H:i'),
            'updated_at'  => $this->updated_at->format('d-m-Y H:i'),
        ];
    }
}
