<?php

namespace App\Filament\Resources\OurServices\Pages;

use App\Filament\Resources\OurServices\OurServiceResource;
use App\Models\OurService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EditOurService extends EditRecord
{
    protected static string $resource = OurServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeUpdate(array $data): array
    {
        if ($data['title_en'] !== $this->record->title_en) {
            $data['slug'] = Str::slug($data['title_en']);
        }
        return $data;
    }

    public function afterUpdate()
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
