<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class TestimonialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);

        $language = Session::get('lang', 'ar');
        return [
            'id' => $this->id,
            'name' => $language === 'en' ? $this->name_en : $this->name_ar,
            'content' => $language === 'en' ? $this->content_en : $this->content_ar,
            'job_title' => $this->job_title,
            'rating' => $this->rating,
            'image' => $this->mainImageUrl,
        ];
    }
}
