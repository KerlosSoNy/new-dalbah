<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        $content = $this->getCategoryContent(Session::get('lang', 'ar'));
        return $content;
    }

    private function getCategoryContent(string $language)
    {
        return [
            'name' => $language === 'en' ? $this->name_en : $this->name_ar,
            'description' => $language === 'en' ? $this->description_en : $this->description_ar,
            'products_count' => $this->whenCounted('products'),
            'slug' => $this->slug,
            'image' => $this->mainImageUrl ? $this->mainImageUrl : asset('images/logo.jpeg'),
        ];
    }
}
