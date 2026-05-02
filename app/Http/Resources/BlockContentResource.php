<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlockContentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'section_key' => $this->section->key ?? null,
            'block_key' => $this->block->key ?? null,
            $this->mergeWhen($this->transformed_details, $this->transformed_details),
        ];
    }
}
