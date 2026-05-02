<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record->is_published && $this->record->published_at == null) {
            $data['published_at'] = now();
        }
        if ($data['is_published'] == false) {
            $data['published_at'] = null;
        }
        if ($data['title_en'] != $this->record->title_en) {
            $data['slug'] = Str::slug($data['title_en']);
        }
        return $data;
    }
}
