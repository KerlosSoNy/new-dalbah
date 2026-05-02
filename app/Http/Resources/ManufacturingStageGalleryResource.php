<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufacturingStageGalleryResource extends JsonResource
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
            'gallery_items' => $this->whenLoaded('galleryItems', function () {
                return ManufacturingStageGalleryItemResource::collection($this->galleryItems);
            }),
            'views_count' => $this->views_count,
            'is_featured' => $this->is_featured,
            'gallery_items_count' => $this->whenCounted('galleryItems'),
            'cover_image' => $this->galleryItems()?->first()?->thumbnailImageUrl ?? asset('images/logo.jpeg'),
            'stage' => $this->whenLoaded('manufacturingStage', function () {
                return new ManufacturingStageResource($this->manufacturingStage);
            }),
        ];
    }
}
