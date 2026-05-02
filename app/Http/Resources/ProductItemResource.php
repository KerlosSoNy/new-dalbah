<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class ProductItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        $content = $this->getProductItemContent(Session::get('lang', 'ar'));
        return [
            'title' => $content['title'],
            'description' => $content['description'],
            'image' => $this->imageUrl ?? asset('images/logo.jpeg'),
            'is_featured' => $this->is_featured,
            'is_new' => $this->published_at && $this->published_at->diffInMonths(now()) <= 1,
        ];
    }

    private function getProductItemContent(string $language)
    {
        return [
            'title' => $language === 'en' ? $this->title_en : $this->title_ar,
            'description' => $language === 'en' ? $this->description_en : $this->description_ar,
        ];
    }
}
