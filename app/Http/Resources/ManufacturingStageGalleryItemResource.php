<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufacturingStageGalleryItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'image' => $this->imageUrl ?? asset('images/logo.jpeg'),
            'is_featured' => $this->is_featured,
            'is_new' => $this->published_at && $this->published_at->diffInMonths(now()) <= 1,
        ];
    }
}
