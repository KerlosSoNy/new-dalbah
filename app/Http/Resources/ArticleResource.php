<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        $content = $this->getArticleContent(Session::get('lang', 'ar'));
        return [
            'id' => $this->id,
            'title' => $content['title'],
            'short_description' => $content['short_description'],
            'author' => $content['author'],
            'slug' => $this->slug,
            'category' => $content['category'],
            'is_featured' => $content['is_featured'],
            'is_popular' => $content['is_popular'],
            'reading_time' => $content['reading_time'],
            'views' => $content['views'],
            'published_at' => $content['published_at'],
            'main_image' => $content['main_image'],
            'content' => $content['content'],
        ];
    }

    /**
     * Get the article content for a specific language
     * @param string $language
     * @return array
     */
    private function getArticleContent(string $language)
    {
        return [
            'title' => $language === 'en' ? $this->title_en : $this->title_ar,
            'short_description' => $language === 'en' ? $this->short_description_en : $this->short_description_ar,
            'author' => $language === 'en' ? $this->author_en : $this->author_ar,
            'category' => new CategoryResource($this->category),
            'is_featured' => $this->is_featured,
            'is_popular' => $this->is_popular,
            'reading_time' => $this->reading_time,
            'views' => $this->views,
            'published_at' => $this->published_at,
            'main_image' => $this->mainImageUrl,
            'content' => $this->getContentByLanguage($language),
        ];
    }
}
