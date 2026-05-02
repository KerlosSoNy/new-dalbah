<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class FaqResource extends JsonResource
{

    /**
     * The "data" wrapper that should be applied.
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        $language = Session::get('lang', 'ar');
        $content = $this->getFaqContent($language);
        return [
            'question' => $content['question'],
            'answer' => $content['answer'],
            'category' => new CategoryResource($this->category),
        ];
    }

    private function getFaqContent(string $language)
    {
        return [
            'question' => $language === 'en' ? $this->question_en : $this->question_ar,
            'answer' => $language === 'en' ? $this->answer_en : $this->answer_ar,
        ];
    }
}
