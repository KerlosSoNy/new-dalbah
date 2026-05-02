<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        $content = $this->getProductContent(Session::get('lang', 'ar'));
        return [
            'slug' => $this->slug,
            'title' => $content['title'],
            'description' => $content['description'],
            'category' => new CategoryResource($this->category),
            'views_count' => $this->views_count,
            'items_count' => $this->items_count,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'cover_image' => $this->items()?->first()?->thumbnailImageUrl ?? asset('images/logo.jpeg'),
            'items' => $this->whenLoaded('items', function () {
                return ProductItemResource::collection($this->items);
            }),
        ];
    }

    private function getProductContent(string $language)
    {
        return [
            'title' => $language === 'en' ? $this->title_en : $this->title_ar,
            'description' => $language === 'en' ? $this->description_en : $this->description_ar,
        ];
    }
}
