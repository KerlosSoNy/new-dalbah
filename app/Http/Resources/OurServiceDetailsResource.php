<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class OurServiceDetailsResource extends JsonResource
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
            'slug' => $this->slug,
            'title' => $language === 'en' ? $this->title_en : $this->title_ar,
            'testimonials_avg' => number_format($this->testimonials_avg_rating ?? 0, 1),
            'description' => $language === 'en' ? $this->description_en : $this->description_ar,
            'first_image' => $this->firstImageUrl ? $this->firstImageUrl : asset('images/logo.jpeg'),
            'second_image' => $this->secondImageUrl ? $this->secondImageUrl : asset('images/logo.jpeg'),

            // Steps
            // Get only the steps that have the language key
            'steps' => collect($this->steps)->filter(function ($step) use ($language) {
                return $step['language'] === $language;
            })->values(),
            'features' => collect($this->features)->filter(function ($feature) use ($language) {
                return $feature['language'] === $language;
            })->values(),
            'stages' => collect($this->stages)->filter(function ($stage) use ($language) {
                return $stage['language'] === $language;
            })->values(),
            'why_choose_us' => collect($this->why_choose_us)->filter(function ($reason) use ($language) {
                return $reason['language'] === $language;
            })->values(),
            // FAQs
            'faqs' => $this->whenLoaded('faqs', function () {
                return FaqResource::collection($this->faqs);
            }),
            // Testimonials
            'testimonials' => $this->whenLoaded('testimonials', function () {
                return TestimonialResource::collection($this->testimonials);
            }),
        ];
    }
}
