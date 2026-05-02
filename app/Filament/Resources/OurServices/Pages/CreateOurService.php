<?php

namespace App\Filament\Resources\OurServices\Pages;

use App\Filament\Resources\OurServices\OurServiceResource;
use App\Models\OurService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CreateOurService extends CreateRecord
{
    protected static string $resource = OurServiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = Str::slug($data['title_en']);
        return $data;
    }

    public function afterCreate()
    {
        // Refresh Cache and recache
        Cache::forget('our_services');
        Cache::remember('our_services', 60 * 60 * 24, function () {
            return OurService::where('active', true)
                ->orderBy('order', 'asc')
                ->get(['slug', 'title_en', 'title_ar']);
        });
    }
}
