<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class OurServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $language = Session::get('lang', 'ar');
        return [
            'slug' => $this->slug,
            'title' => $language === 'en' ? $this->title_en : $this->title_ar,
        ];
    }
}
