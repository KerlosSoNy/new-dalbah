<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufacturingStageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'order' => $this->order,
            'galleries_count' => $this->whenCounted('galleries'),
            'galleries' => $this->whenLoaded('galleries', function () {
                return ManufacturingStageGalleryResource::collection($this->galleries);
            }),
        ];
    }
}
