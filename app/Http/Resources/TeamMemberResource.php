<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Session;

class TeamMemberResource extends JsonResource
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
            'name' => $language === 'en' ? $this->name_en : $this->name_ar,
            'position' => $this->position,
            'email' => $this->email,
            'phone' => $this->phone,
            'image' => $this->profileImageUrl,
        ];
    }
}
